<?php 
use App\Http\Controllers\Api\ProcessingRunController;
use App\Http\Middleware\VerifyAiEngineSignature;
use Illuminate\Support\Facades\Route;

Route::post(
    '/internal/runs/{run}/callback',
    [ProcessingRunController::class, 'callback']
)->middleware(VerifyAiEngineSignature::class);