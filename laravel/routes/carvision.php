<?php
use App\Http\Controllers\Api\ProcessingRunController as C;
use App\Http\Middleware\VerifyAiEngineSignature;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Route;

// API do protótipo (em produção: proteger com auth:sanctum)
Route::prefix('api/v1')->withoutMiddleware([ValidateCsrfToken::class])->group(function () {
    Route::get('regions', [C::class, 'regions']);
    Route::get('classes', [C::class, 'classes']);
    Route::post('runs', [C::class, 'store']);
    Route::get('runs/{run}', [C::class, 'show']);
    Route::get('runs/{run}/geojson', [C::class, 'geojson']);
    Route::get('runs/{run}/stats', [C::class, 'stats']);
    Route::post('classifications/{id}/validate', [C::class, 'validateClassification']);
});

// Callback do motor Python (HMAC)
/* Route::post('api/internal/runs/{run}/callback', [C::class, 'callback'])
    ->withoutMiddleware([ValidateCsrfToken::class])
    ->middleware(VerifyAiEngineSignature::class);
*/

Route::view('/', 'map.index');
