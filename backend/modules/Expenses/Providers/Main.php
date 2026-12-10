<?php

namespace Modules\Expenses\Providers;

use App\Models\Auth\User;
use App\Models\Document\Document;
use App\Models\Document\DocumentItem;
use App\Traits\Modules;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\ServiceProvider;
use Modules\Expenses\Http\Middleware\ClaimedByEmployee;
use Modules\Expenses\Models\DocumentItemAddition;
use Modules\Expenses\Models\ExpenseClaim;
use Modules\Expenses\Models\ExpenseClaimDetails;

class Main extends ServiceProvider
{
    use Modules;

    public function boot()
    {
        $this->loadViews();
        $this->loadTranslations();
        $this->loadMigrations();
        $this->registerDynamicRelations();
        $this->registerObservers();
        $this->registerMiddlewares();
        $this->loadViewComponents();
    }

    public function register()
    {
        $this->loadConfig();
        $this->loadRoutes();
    }

    public function loadViews()
    {
        $this->loadViewsFrom(__DIR__ . '/../Resources/views', 'expenses');
    }

    public function loadTranslations()
    {
        $this->loadTranslationsFrom(__DIR__ . '/../Resources/lang', 'expenses');
    }

    public function loadMigrations()
    {
        $this->loadMigrationsFrom(__DIR__ . '/../Database/Migrations');
    }

    public function loadConfig()
    {
        $replaceConfigs = ['setting', 'search-string', 'type'];

        foreach ($replaceConfigs as $config) {
            Config::set($config, array_merge_recursive(
                Config::get($config),
                require __DIR__ . '/../Config/' . $config . '.php'
            ));
        }

//        $this->mergeConfigFrom(__DIR__ . '/../Config/config.php', 'expenses');
    }

    public function registerDynamicRelations()
    {
        Document::resolveRelationUsing('expense_claim_additions', function ($documentModel) {
            return $documentModel->hasManyThrough(DocumentItemAddition::class, DocumentItem::class, 'document_id', 'document_item_id', 'id', 'id');
        });
        DocumentItem::resolveRelationUsing('expense_claim_addition', function ($documentItemModel) {
            return $documentItemModel->hasOne(DocumentItemAddition::class, 'document_item_id', 'id');
        });
        if ($this->moduleExists('employees')) {
            $model = 'Modules\Employees\Models\Employee';

            $model::resolveRelationUsing('approvers', function ($employee) {
                return $employee->belongsToMany(User::class, 'expenses_approver_employee', 'employee_id', 'user_id');
            });
            $model::resolveRelationUsing('expense_claim_details', function ($employee) {
                return $employee->hasMany(ExpenseClaimDetails::class, 'employee_id', 'id');
            });
        }
    }

    public function registerObservers()
    {
        Document::observe('Modules\Expenses\Observers\Document');
        DocumentItem::observe('Modules\Expenses\Observers\DocumentItem');
        ExpenseClaim::observe('Modules\Expenses\Observers\ExpenseClaim');
    }

    public function registerMiddlewares()
    {
        $router = $this->app->make(Router::class);

        $router->aliasMiddleware('expenses.claimed_by_employee', ClaimedByEmployee::class);
    }

    public function loadViewComponents()
    {
        Blade::componentNamespace('Modules\\Expenses\\View\\Components', 'expenses');
    }

    public function loadRoutes()
    {
        if (app()->routesAreCached()) {
            return;
        }

        $routes = [
            'admin.php',
        ];

        foreach ($routes as $route) {
            $this->loadRoutesFrom(__DIR__ . '/../Routes/' . $route);
        }
    }
}
