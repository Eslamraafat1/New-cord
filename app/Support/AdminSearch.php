<?php

namespace App\Support;

use App\Models;
use Illuminate\Database\Eloquent\Builder;

/** What the search box looks through in each dashboard list. */
class AdminSearch
{
    private const TITLES = ['title_en', 'title_ar', 'slug_en', 'slug_ar'];
    private const NAMES = ['name_en', 'name_ar'];
    private const BY_TITLE = ['Search by title or category', 'دوّر بالعنوان أو القسم'];
    private const BY_NAME = ['Search by name', 'دوّر بالاسم'];
    private const LINKS = [Models\PageSetting::class, ['page_name', 'canonical_url_en', 'canonical_url_ar'], ['Search by page or link', 'دوّر باسم الصفحة أو اللينك']];

    /** route => [model, columns, [English hint, Arabic hint], search the category's name too] */
    private const LISTS = [
        'articles.index' => [Models\Article::class, self::TITLES, self::BY_TITLE, true],
        'news.index' => [Models\News::class, self::TITLES, self::BY_TITLE, true],
        'marketing-news.index' => [Models\MarketingNews::class, self::TITLES, self::BY_TITLE, true],
        'dashboard.packages.index' => [Models\Package::class, ['number', 'title_en', 'title_ar'], self::BY_TITLE, true],
        'dashboard.case-study.index' => [Models\CaseStudy::class, [...self::TITLES, 'client_name_en', 'client_name_ar'], ['Search by title or client', 'دوّر بالعنوان أو العميل']],
        'methodologies.index' => [Models\Methodology::class, [...self::TITLES, 'description_en', 'description_ar'], ['Search by title or description', 'دوّر بالعنوان أو الوصف']],
        'sliders.index' => [Models\Slider::class, ['title_en', 'title_ar', 'description_en', 'description_ar'], ['Search by title or description', 'دوّر بالعنوان أو الوصف']],
        'faqs.index' => [Models\Faq::class, ['question_en', 'question_ar', 'answer_en', 'answer_ar'], ['Search questions and answers', 'دوّر في الأسئلة والإجابات']],
        'offers.index' => [Models\Offer::class, [...self::NAMES, 'slug_en', 'slug_ar'], self::BY_NAME],
        'offers.products.index' => [Models\OfferProduct::class, self::NAMES, self::BY_NAME],
        'categories.index' => [Models\Category::class, [...self::NAMES, 'slug_en', 'slug_ar'], self::BY_NAME],
        'news-categories.index' => [Models\NewsCategory::class, self::NAMES, self::BY_NAME],
        'marketing_news_categories.index' => [Models\MarketingNewsCategory::class, self::NAMES, self::BY_NAME],
        'dashboard.package_categories.index' => [Models\PackageCategory::class, self::NAMES, self::BY_NAME],
        'clients.index' => [Models\Client::class, [...self::NAMES, 'alt_image_en', 'alt_image_ar', 'slug_en', 'slug_ar'], self::BY_NAME],
        'partners.index' => [Models\Partner::class, [...self::NAMES, 'position_en', 'position_ar'], ['Search by name or position', 'دوّر بالاسم أو المنصب']],
        'contact-us.index' => [Models\ContactUs::class, ['name', 'phone', 'email', 'subject', 'position', 'message'], ['Search by name, phone, email or message', 'دوّر بالاسم أو التليفون أو الإيميل أو الرسالة']],
        'leads.index' => [Models\Lead::class, ['name', 'phone', 'email', 'product', 'address', 'message'], ['Search by name, phone, email or message', 'دوّر بالاسم أو التليفون أو الإيميل أو الرسالة']],
        'reservations.index' => [Models\Reservation::class, ['name', 'phone', 'email', 'hotel_name', 'message'], ['Search by name, phone or email', 'دوّر بالاسم أو التليفون أو الإيميل']],
        'users.index' => [Models\User::class, ['name', 'username', 'phone', 'email'], ['Search by name, phone or email', 'دوّر بالاسم أو التليفون أو الإيميل']],
        'business-cards.index' => [Models\BusinessCard::class, ['name', 'job_title', 'company', 'email'], ['Search by name, job or email', 'دوّر بالاسم أو الوظيفة أو الإيميل']],
        'dashboard.depuzzle.campaigns.index' => [Models\Depuzzle\Campaign::class, ['name', 'name_en', 'name_ar', 'slug'], self::BY_NAME],
        'benefits.index' => [Models\Benefit::class, ['title', 'description'], self::BY_NAME],
        'products.index' => [Models\Product::class, ['name', 'description'], self::BY_NAME],
        'certifications.index' => [Models\Certification::class, ['name'], self::BY_NAME],
        'galleries.index' => [Models\Gallery::class, ['title'], self::BY_NAME],
        // One screen under three addresses
        'page_settings.index' => self::LINKS,
        'page-settings.index' => self::LINKS,
        'page-settings.create' => self::LINKS,
    ];

    /** The current list's settings, or null when this page has no search. */
    public static function current(): ?array
    {
        return self::LISTS[request()->route()?->getName() ?? ''] ?? null;
    }

    public static function text(): string
    {
        $q = request()->query('q');

        return is_string($q) ? mb_substr(trim($q), 0, 100) : '';
    }

    public static function hint(): string
    {
        return self::current()[2][app('translator')->getLocale() === 'ar' ? 1 : 0];
    }

    /** Every word has to be found, in any of the columns. A number also finds the record with that ID. */
    public static function apply(Builder $query, array $list, string $text): void
    {
        $table = $query->getModel()->getTable();
        foreach (preg_split('/\s+/u', $text, -1, PREG_SPLIT_NO_EMPTY) as $word) {
            $word = strtr($word, array_combine(preg_split('//u', '٠١٢٣٤٥٦٧٨٩', -1, PREG_SPLIT_NO_EMPTY), range(0, 9)));
            $match = self::match($word);
            $query->where(function (Builder $w) use ($table, $list, $word, $match) {
                foreach ($list[1] as $column) {
                    $w->orWhere("$table.$column", ...$match);
                }
                if ($list[3] ?? false) {
                    $w->orWhereHas('category', fn (Builder $c) => $c->where(
                        fn (Builder $n) => $n->where('name_en', ...$match)->orWhere('name_ar', ...$match)
                    ));
                }
                if (preg_match('/^#?(\d{1,9})$/', $word, $m)) {
                    $w->orWhere("$table.id", (int) $m[1]);
                }
            });
        }
    }

    /** [operator, value]. Arabic letters people type either way (أ/ا, ة/ه, ى/ي) match each other. */
    private static function match(string $word): array
    {
        if (! preg_match('/[اأإآةهىي]/u', $word)) {
            return ['like', '%' . addcslashes($word, '\\%_') . '%']; // much faster on the long message lists
        }

        return ['regexp', preg_replace(['/[اأإآ]/u', '/[ةه]/u', '/[ىي]/u'], ['[اأإآ]', '[ةه]', '[ىي]'], preg_quote($word))];
    }
}
