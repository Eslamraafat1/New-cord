<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Support\AdminMenu;
use Illuminate\Support\Facades\DB;

class OverviewController extends Controller
{
    public function __invoke()
    {
        $counts = [];
        foreach ([
            ['articles', 'articles.index', 'Portfolio', 'th-large'],
            ['news', 'news.index', 'Our news', 'newspaper-o'],
            ['marketing_news', 'marketing-news.index', 'Marketing news', 'bullhorn'],
            ['case_study', 'dashboard.case-study.index', 'Case studies', 'line-chart'],
            ['clients', 'clients.index', 'Clients', 'handshake-o'],
            ['offers', 'offers.index', 'Services', 'briefcase'],
        ] as [$table, $route, $label, $icon]) {
            if (AdminMenu::can($route)) {
                $counts[] = ['count' => DB::table($table)->count(), 'url' => route($route), 'label' => $label, 'icon' => $icon];
            }
        }

        $inbox = [];
        foreach ([['contact_us', 'contact-us', 'Contact messages'], ['leads', 'leads', 'Leads']] as [$table, $route, $label]) {
            if (AdminMenu::can("$route.index")) {
                $inbox[] = [
                    'label' => $label,
                    'route' => $route,
                    'month' => DB::table($table)->where('created_at', '>=', now()->subDays(30))->count(),
                    'latest' => DB::table($table)->orderByDesc('id')->limit(5)->get(['id', 'name', 'message', 'created_at']),
                ];
            }
        }

        $edits = DB::table('studio_overrides')->selectRaw('COUNT(published) as live, COUNT(draft) as drafts')->first();

        return view('dashboard.home.home', compact('counts', 'inbox', 'edits'));
    }
}
