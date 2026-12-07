<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifyAiEngineSignature
{
    public function handle(Request $request, Closure $next)
    {
        $expected = hash_hmac('sha256', $request->getContent(), config('carvision.shared_secret'));
        abort_unless(hash_equals($expected, (string) $request->header('X-CarVision-Signature')), 401, 'Assinatura inválida');
        return $next($request);
    }
}
