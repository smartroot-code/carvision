<?php
namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

/** TODO (MVP): implementar. Fila: reporting */
class GenerateClassificationReport implements ShouldQueue
{
    use Dispatchable, Queueable;

    public function __construct(public string $runId) { $this->onQueue('reporting'); }

    public function handle(): void
    {
        // Implementar conforme a proposta técnica.
    }
}
