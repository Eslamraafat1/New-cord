<?php

namespace App\Support;

use Illuminate\Support\Facades\Route;

/** The dashboard's sections, and which account sees which (same rules as the old sidebar). */
class AdminMenu
{
    private const LIMITED = [
        2 => ['settings.index', 'news.index', 'marketing-news.index', 'offers.index', 'sliders.index', 'categories.index', 'articles.index'],
        3 => ['news.index', 'marketing-news.index', 'offers.index', 'leads.index', 'contact-us.index'],
    ];

    /** [title => [[route, label, icon, active route patterns, hash]]] */
    private const GROUPS = [
        '' => [
            ['admin.home', 'Home', 'home', ['admin.home']],
        ],
        'Site texts' => [
            ['studio.home', 'Edit on the page', 'mouse-pointer', ['studio.home'], '#/editor'],
            ['studio.home', 'Google titles', 'google', ['studio.home'], '#/seo'],
            ['studio.home', 'All texts', 'language', ['studio.home'], '#/texts'],
            ['studio.home', 'Change history', 'history', ['studio.home'], '#/changes'],
        ],
        'Content' => [
            ['sliders.index', 'Slider', 'picture-o', ['sliders.*']],
            ['offers.index', 'Services', 'briefcase', ['offers.*']],
            ['categories.index', 'Portfolio categories', 'folder-o', ['categories.*']],
            ['articles.index', 'Portfolio', 'th-large', ['articles.*']],
            ['dashboard.case-study.index', 'Case studies', 'line-chart', ['dashboard.case-study.*']],
            ['clients.index', 'Clients', 'handshake-o', ['clients.*']],
            ['partners.index', 'Board', 'users', ['partners.*']],
            ['methodologies.index', 'Methodology', 'sitemap', ['methodologies.*']],
        ],
        'News' => [
            ['news.index', 'Our news', 'newspaper-o', ['news.*']],
            ['marketing-news.index', 'Marketing news', 'bullhorn', ['marketing-news.*']],
        ],
        'Packages and FAQs' => [
            ['dashboard.packages.index', 'Packages', 'cubes', ['dashboard.packages.*']],
            ['dashboard.package_categories.index', 'Package categories', 'folder-o', ['dashboard.package_categories.*']],
            ['faqs.index', 'FAQs', 'question-circle-o', ['faqs.index', 'faqs.create', 'faqs.edit']],
            ['faqs.editSection', 'FAQ section title', 'header', ['faqs.editSection']],
        ],
        'Messages' => [
            ['contact-us.index', 'Contact messages', 'envelope-o', ['contact-us.*']],
            ['leads.index', 'Leads', 'inbox', ['leads.*']],
        ],
        'Extras' => [
            ['business-cards.index', 'QR cards', 'qrcode', ['business-cards.*']],
            ['dashboard.depuzzle.campaigns.index', 'Puzzle game', 'puzzle-piece', ['dashboard.depuzzle.campaigns.*']],
            ['dashboard.depuzzle.leads.index', 'Game leads', 'gift', ['dashboard.depuzzle.leads.*']],
        ],
        'Settings' => [
            ['settings.index', 'Site settings', 'cog', ['settings.*']],
            ['site-parts.index', 'Menu and design', 'paint-brush', ['site-parts.*']],
            ['page_settings.index', 'Canonical links', 'link', ['page_settings.*', 'page-settings.*']],
            ['users.index', 'Users', 'user-o', ['users.*']],
        ],
    ];

    public static function can(string $route): bool
    {
        $id = auth()->id();

        return $id === 1 || in_array($route, ['admin.home', 'studio.home'], true) || in_array($route, self::LIMITED[$id] ?? [], true);
    }

    public static function groups(): array
    {
        $groups = [];
        foreach (self::GROUPS as $title => $items) {
            foreach ($items as $item) {
                if (self::can($item[0])) {
                    $groups[$title][] = [
                        'url' => route($item[0]) . ($item[4] ?? ''),
                        'label' => $item[1],
                        'icon' => $item[2],
                        'active' => Route::is(...$item[3]),
                        'hash' => $item[4] ?? null,
                    ];
                }
            }
        }

        return $groups;
    }
}
