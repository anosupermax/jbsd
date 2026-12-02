<?php

namespace App\Http\Middleware;

use App\Models\PageVisit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class TrackLandingPageVisit
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->isMethod('GET') || ! $response->isSuccessful()) {
            return $response;
        }

        try {
            $now = now()->timezone(config('site.visitor_timezone'));

            PageVisit::query()->insertOrIgnore([
                'visitor_hash' => hash('sha256', implode('|', [
                    (string) $request->ip(),
                    (string) config('app.key'),
                ])),
                'visited_on' => $now->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        } catch (Throwable $exception) {
            report($exception);
        }

        return $response;
    }
}
