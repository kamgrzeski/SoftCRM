<?php

namespace App\Services;

use App\Enums\Settings;
use App\Queries\ClientQueries;
use App\Queries\CompanyQueries;
use App\Queries\DealQueries;
use App\Queries\EmployeeQueries;
use App\Queries\FinanceQueries;
use App\Queries\ProductQueries;
use App\Queries\SaleQueries;
use App\Queries\SettingQueries;
use App\Queries\SystemLogQueries;
use App\Queries\TaskQueries;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    private const CACHE_KEY = 'dashboard.metrics';

    public function __construct(
        private readonly ClientService $clientService,
        private readonly CompaniesService $companiesService,
        private readonly CalculateCashService $calculateCashService,
        private readonly EmployeesService $employeesService,
        private readonly DealsService $dealsService,
        private readonly TasksService $tasksService,
        private readonly GraphDataService $graphDataService,
    ) {}

    public function getDashboardData(): array
    {
        $metrics = $this->getCachedMetrics();


        return [
            'metrics' => $metrics,
            'currency' => $metrics['currency'],
            'tasksGraphData' => $this->graphDataService->taskGraphData(),
            'itemsCountGraphData' => $this->graphDataService->itemsCountGraphData(),
            'tasks' => TaskQueries::formatTasks(),
            'companies' => CompanyQueries::getCompaniesSortedByCreatedAt()->take(10),
            'products' => ProductQueries::getProductsByCreatedAt()->take(10),
        ];
    }

    public function refreshCache(): void
    {
        Cache::forget(self::CACHE_KEY);
        $this->getCachedMetrics();
    }

    private function getCachedMetrics(): array
    {
        $ttl = config('crm.dashboard_cache_ttl', 3600);

        return Cache::remember(self::CACHE_KEY, $ttl, fn (): array => [
            'countClients' => ClientQueries::getCountAll(),
            'deactivatedClients' => ClientQueries::getDeactivated(),
            'clientsInLatestMonth' => $this->clientService->loadClientsInLatestMonth(),
            'countCompanies' => CompanyQueries::countAll(),
            'deactivatedCompanies' => CompanyQueries::getDeactivated(),
            'companiesInLatestMonth' => $this->companiesService->loadCompaniesInLatestMonth(),
            'countEmployees' => EmployeeQueries::countAll(),
            'deactivatedEmployees' => EmployeeQueries::getDeactivated(),
            'employeesInLatestMonth' => $this->employeesService->loadEmployeesInLatestMonth(),
            'countDeals' => DealQueries::countAll(),
            'deactivatedDeals' => DealQueries::getDeactivated(),
            'dealsInLatestMonth' => $this->dealsService->loadDealsInLatestMonth(),
            'countFinances' => FinanceQueries::countAll(),
            'countProducts' => ProductQueries::countAll(),
            'countTasks' => TaskQueries::countAll(),
            'completedTasks' => $this->tasksService->loadCompletedTasks(),
            'uncompletedTasks' => $this->tasksService->loadUncompletedTasks(),
            'countSales' => SaleQueries::countAll(),
            'todayIncome' => $this->calculateCashService->loadCountTodayIncome(),
            'yesterdayIncome' => $this->calculateCashService->loadCountYesterdayIncome(),
            'cashTurnover' => $this->calculateCashService->loadCountCashTurnover(),
            'countAllRowsInDb' => $this->calculateCashService->loadCountAllRowsInDb(),
            'countSystemLogs' => SystemLogQueries::countAll(),

            'loadingCircle' => SettingQueries::getSettingValue(Settings::LOADING_CIRCLE->value),
            'currency' => SettingQueries::getSettingValue(Settings::CURRENCY->value),
            'lastDeployTime' => SettingQueries::getSettingValue(Settings::LAST_DEPLOY_TIME->value),
            'lastDeployVersion' => SettingQueries::getSettingValue(Settings::LAST_DEPLOY_VERSION->value),
        ]);
    }
}
