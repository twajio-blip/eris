<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('layouts.*', function ($view): void {
            $navCategories = DB::table('tblcategory')
                ->limit(10)
                ->get();

            $footerLatestJobs = DB::table('tbljob')
                ->join('tblcompany', 'tblcompany.COMPANYID', '=', 'tbljob.COMPANYID')
                ->select('tbljob.JOBID', 'tbljob.OCCUPATIONTITLE', 'tblcompany.COMPANYNAME')
                ->orderByDesc('tbljob.DATEPOSTED')
                ->limit(3)
                ->get();

            $view->with([
                'navCategories' => $navCategories,
                'footerLatestJobs' => $footerLatestJobs,
            ]);
        });
    }
}
