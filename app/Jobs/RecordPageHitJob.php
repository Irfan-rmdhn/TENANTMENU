<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;

class RecordPageHitJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        protected string $hitableType,
        protected int $hitableId,
        protected array $meta,
        protected int $ttlSeconds = 60
    ) {}

    public function handle(): void
    {
        $ip = $this->meta['ip'] ?? 'unknown';

        $cacheKey = sprintf(
            'page_hit:%s:%s:%s',
            $this->hitableType,
            $this->hitableId,
            $ip
        );

        if (Cache::has($cacheKey)) {
            return;
        }

        Cache::put($cacheKey, true, now()->addSeconds($this->ttlSeconds));

        $model = $this->hitableType::find($this->hitableId);

        if (! $model) {
            return;
        }

        $model->hits()->create([
            'ip_address' => $ip,
            'user_agent' => $this->meta['user_agent'] ?? null,
            'referrer' => $this->meta['referrer'] ?? null,
        ]);

        // $model->increment('hit');

        $this->recordDailyHit($model, $ip);
    }

    protected function recordDailyHit($model, string $ip): void
    {
        $today = now()->toDateString();

        $dailyHit = $model->dailyHits()->firstOrCreate(
            ['date' => $today],
            ['hit' => 0]
        );

        $dailyHit->increment('hit');

        $model->increment('hit');
    }
}
