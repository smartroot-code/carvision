<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

/** TODO (MVP): implementar. Fila: acquisition */
class AcquireSatelliteImages implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(public string $runId) { $this->onQueue('acquisition'); }

    public function handle(): void
    {
        // Implementar conforme a proposta técnica.
    }
}
