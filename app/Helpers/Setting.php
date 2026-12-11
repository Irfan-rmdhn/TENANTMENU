<?php

if (! function_exists('setting')) {
    function setting(string $key, mixed $default = null): mixed
    {
        return app(\App\Services\AppSettingService::class)->get($key, $default);
    }
}

if (! function_exists('track_page_hit')) {
    function track_page_hit($model)
    {
        return \App\Jobs\RecordPageHitJob::dispatch(
            get_class($model),
            $model->getKey(),
            [
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'referrer' => request()->header('referer'),
            ]
        );
    }
}
