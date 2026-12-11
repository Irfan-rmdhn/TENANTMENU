<?php

namespace App\Services;

use App\Models\PageHitDaily;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Database\Eloquent\Collection;

class PageHitService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public static function getData($length = 30): Collection
    {
        return PageHitDaily::take($length)->get();
    }

    public static function getDataRaw($length = 30): Collection
    {
        return PageHitDaily::selectRaw('date, SUM(hit) as hit')->groupBy('date')->take($length)->get();
    }

    public static function getModelDataRaw($model, $length = 30): Collection
    {
        return PageHitDaily::where('hitable_type', $model)->take($length)->orderBy('date', 'asc')->get();
    }

    public static function thisMonthData(): Collection
    {
        return PageHitDaily::whereMonth('date', now()->month)->get();
    }

    public static function getTodayData(): Collection
    {
        return PageHitDaily::where('date', now()->format('Y-m-d'))->get();
    }

    public static function getTodayHit(): int
    {
        return self::getTodayData()->sum('hit');
    }

    public static function getStats($length = 7): array
    {
        $rows = PageHitDaily::selectRaw('date, hitable_type, SUM(hit) as hit')->groupBy('date')->take($length)->get();

        return [
            'count' => $rows->sum('hit'),
            'rows' => $rows,
        ];
    }

    public static function thisMonthStats($length = null): array
    {
        $count = self::thisMonthData()->sum('hit');
        $rows = self::thisMonthData()
            ->groupBy('date')
            ->when($length, fn ($q) => $q->take($length))
            ->map
            ->sum('hit');

        return [
            'count' => $count,
            'rows' => $rows,
        ];
    }

    public static function getModelStats($length = 7): array
    {
        $rows = PageHitDaily::selectRaw('hitable_type, SUM(hit) as hit')->groupBy('hitable_type')->take($length)->get();

        return [
            'count' => $rows->sum('hit'),
            'rows' => $rows->pluck('hit')->toArray(),
        ];
    }

    public static function getModelData($model, $length = 7): Collection
    {
        return PageHitDaily::selectRaw('date, hitable_type, SUM(hit) as hit')->where('hitable_type', $model)->groupBy('hitable_type')->take($length)->get();
    }

    public static function getModelStatsDaily($model, $length = 7): Collection
    {
        return PageHitDaily::selectRaw('date, hitable_type, SUM(hit) as hit')->where('hitable_type', $model)->groupBy('date', 'hitable_type')->take($length)->get();
    }

    public static function chartData($length): array
    {
        $raw = self::getDataRaw($length ?? 30)
            ->mapWithKeys(fn ($item) => [
                $item->date->toDateString() => (int) $item->hit,
            ]);

        $start = Carbon::parse(today()->subDays($length)->toDateString());
        $end = Carbon::parse(today()->toDateString());

        return collect(CarbonPeriod::create($start, $end))
            ->map(fn (Carbon $date) => [
                'date' => $date->toDateString(),
                'hit' => $raw[$date->toDateString()] ?? 0,
                'yesterday_date' => $date->subDay()->toDateString(),
                'yesterday_hit' => $raw[$date->toDateString()] ?? 0,
                'past_month_date' => $date->addDay()->subMonth()->toDateString() ?? 0,
                'past_month_hit' => $raw[$date->toDateString()] ?? 0,
            ])
            ->values()
            ->toArray();
    }

    public static function chartDataModel($model): array
    {
        $raw = self::getModelDataRaw($model, 30)
            ->mapWithKeys(fn ($item) => [
                $item->date->toDateString() => (int) $item->hit,
            ]);

        $start = Carbon::parse($raw->keys()->first());
        $end = Carbon::parse($raw->keys()->last());

        return collect(CarbonPeriod::create($start, $end))
            ->map(fn (Carbon $date) => [
                'date' => $date->toDateString(),
                'hit' => $raw[$date->toDateString()] ?? 0,
            ])
            ->values()
            ->toArray();
    }
}
