<?php

namespace App\Http\Middleware;

use App\Models\SiteVisit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RecordSiteVisit
{
    /**
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($this->shouldRecord($request, $response)) {
            $now = now();

            SiteVisit::query()->insertOrIgnore([
                'visitor' => hash('sha256', $request->ip().'|'.$request->userAgent()),
                'visited_on' => $now->toDateString(),
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        return $response;
    }

    private function shouldRecord(Request $request, Response $response): bool
    {
        return $request->isMethod('GET')
            && ! $request->user()
            && $response->isSuccessful()
            && filled($request->userAgent());
    }
}
