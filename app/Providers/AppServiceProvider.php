<?php

namespace App\Providers;

use App\Models\Page;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if (!defined('LOGINPATH')) {
            define('LOGINPATH', '/admin/login');
        }

        Paginator::defaultView('vendor.pagination.simple-tailwind');

        View::composer('*', function ($view) {
            $professionTitle = 'Partner';
            $appname = 'Astroway';
            $coinIcon = false;
            $walletType = '';

            try {
                $professionTitle = DB::table('systemflag')
                    ->where('name', 'professionTitle')
                    ->value('value') ?: 'Partner';

                $appname = DB::table('systemflag')
                    ->where('name', 'AppName')
                    ->value('value') ?: 'Astroway';

                $coinIcon = systemflag('coinIcon');
                $walletType = strtolower((string) systemflag('walletType'));
            } catch (QueryException $e) {
                Log::warning('Unable to load systemflag values in AppServiceProvider.', [
                    'message' => $e->getMessage(),
                ]);
            }

            // Share the data with the view
            $view->with([
                'professionTitle' => $professionTitle,
                'appname' => $appname
            ]);
            $footerPages = Page::where('isActive', 1)->get();
            $view->with('footerPages', $footerPages);

            // Share them with all Blade views
            View::share('coinIcon', $coinIcon);
            View::share('walletType', $walletType);

        });
    }
}
