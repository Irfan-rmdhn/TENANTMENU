<?php

namespace App\Jobs;

use App\Actions\RegenerateQrAction;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class RegenerateQrJob implements ShouldQueue
{
    use InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public Model $model
    ) {}

    public function handle(RegenerateQrAction $action): void
    {
        $action->execute($this->model);
    }
}
