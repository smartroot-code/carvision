<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

/** TODO (MVP): implementar. Fila: orchestration */
class SubmitChangeDetection implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(public string $runId) { $this->onQueue('orchestration'); }

    public function handle(): void
    {
        // Implementar conforme a proposta técnica.
    }
}
