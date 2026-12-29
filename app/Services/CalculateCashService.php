<?php

namespace App\Services;

use App\Models\Finance;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Task;
use App\Queries\SettingQueries;
use Carbon\Carbon;
use Cknow\Money\Money;
use Illuminate\Support\Facades\DB;

class CalculateCashService
{
    /**
     * @return mixed
     */
    public function loadCountCashTurnover(): mixed
    {
        $productSum = Product::query()
            ->selectRaw('COALESCE(SUM(price * count), 0) as total')
            ->value('total');

        $salesSum = Sale::query()
            ->selectRaw('COALESCE(SUM(price * quantity), 0) as total')
            ->value('total');

        $financesSum = Finance::sum('net');

        $officialSum = $productSum + $salesSum + $financesSum;

        $currency = SettingQueries::getSettingValue('currency');

        if($currency) {
            return Money::{$currency}($officialSum);
        } else {
            return false;
        }
    }

    /**
     * @return mixed
     */
    public function loadCountTodayIncome(): mixed
    {
        $productSum = Product::whereDate('created_at', Carbon::today())
            ->get()
            ->sum(function ($product) {
                return $product->price * $product->count;
            });

        $salesSum = Sale::whereDate('created_at', Carbon::today())
            ->get()
            ->sum(function ($sale) {
                return $sale->price * $sale->quantity;
            });

        $financesSum = Finance::whereDate('created_at', Carbon::today())->sum('net');

        $todayIncome = $productSum + $salesSum + $financesSum;

        $currency = SettingQueries::getSettingValue('currency');

        if($currency) {
            return Money::{$currency}($todayIncome);
        } else {
            return false;
        }
    }

    /**
     * @return mixed
     */
    public function loadCountYesterdayIncome(): mixed
    {
        $productSum = Product::whereDate('created_at', Carbon::yesterday())
            ->get()
            ->sum(function ($product) {
                return $product->price * $product->count;
            });

        $salesSum = Sale::whereDate('created_at', Carbon::yesterday())
            ->get()
            ->sum(function ($sale) {
                return $sale->price * $sale->quantity;
            });

        $financesSum = Finance::whereDate('created_at', Carbon::yesterday())->sum('net');

        $yesterdayIncome = $productSum + $salesSum + $financesSum;

        $currency = SettingQueries::getSettingValue('currency');

        if($currency) {
            return Money::{$currency}($yesterdayIncome);
        } else {
            return false;
        }
    }

    /**
     * @return int
     */
    public function loadCountAllRowsInDb(): int
    {
        $counter = 0;
        $tables = DB::select('SHOW TABLES');
        $databaseName = DB::connection()->getDatabaseName();

        foreach ($tables as $table) {
            $tableName = $table->{'Tables_in_' . $databaseName};
            $counter += DB::table($tableName)->count();
        }

        return $counter;
    }

    public function loadTaskEveryMonth(): array
    {
        $dates = collect();

        $startDate = Carbon::now()->subDays(6)->startOfDay();
        $endDate = Carbon::now()->endOfDay();

        while ($startDate->lte($endDate)) {
            $dates->put($startDate->format('Y-m-d'), 0);
            $startDate->addDay();
        }

        $query = Task::where('created_at', '>=', Carbon::now()->subDays(6)->startOfDay());

        $posts = $query
            ->reorder()
            ->groupBy(DB::raw('DATE(created_at)'))
            ->get([
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as count')
            ])
            ->pluck('count', 'date');

        $dates = $dates->merge($posts);

        return $dates->values()->toArray();
    }
}
