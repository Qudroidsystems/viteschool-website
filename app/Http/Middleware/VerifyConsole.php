<?php

namespace App\Http\Middleware;

use App\Support\ConsoleKey;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

/** Lets only the console in. Each call is signed with the key from Settings, for a few minutes and for one use. */
class VerifyConsole
{
    private const WINDOW = 600; // seconds the two clocks may differ

    public function handle(Request $request, Closure $next)
    {
        if (! $key = ConsoleKey::read()) {
            return $this->no(503, 'not_connected', 'This website has no connection code yet. Make one in its admin, under Settings.');
        }
        $time = (string) $request->header('X-Console-Time');
        $nonce = (string) $request->header('X-Console-Nonce');
        $good = ConsoleKey::sign($key, $request->method(), $request->path(), $time, $nonce, $request->getContent());

        if (strlen($nonce) < 16 || ! hash_equals($good, (string) $request->header('X-Console-Signature'))) {
            return $this->no(401, 'bad_key', 'The key does not match this website.');
        }
        if (abs(time() - (int) $time) > self::WINDOW) {
            return $this->no(401, 'clock', 'The console clock and the website clock are too far apart.');
        }
        if (! Cache::add('console_nonce_'.hash('sha256', $nonce), 1, self::WINDOW * 2)) {
            return $this->no(401, 'replayed', 'This request was already used.');
        }
        $response = $next($request);
        $response->headers->set('Cache-Control', 'no-store, private');

        return $response;
    }

    private function no(int $status, string $code, string $message)
    {
        return response()->json(['ok' => false, 'code' => $code, 'message' => $message], $status);
    }
}
