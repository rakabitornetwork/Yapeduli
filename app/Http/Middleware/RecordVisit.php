<?php

namespace App\Http\Middleware;

use App\Models\Visit;
use App\Support\UserAgent;
use App\Support\VisitorIp;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Lottery;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class RecordVisit
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $this->record($request);

        return $next($request);
    }

    /**
     * Record the visit before the page is built, so its counter includes the current visitor.
     * Bots, link prefetches and signed-in admins are not counted.
     */
    private function record(Request $request): void
    {
        $userAgent = new UserAgent((string) $request->userAgent());
        $isPrefetch = str_contains($request->header('Sec-Purpose', $request->header('Purpose', '')), 'prefetch');

        if (! $request->isMethod('GET') || $request->user() || $isPrefetch || $userAgent->isBot()) {
            return;
        }

        rescue(function () use ($request, $userAgent): void {
            $ipAddress = VisitorIp::from($request);
            $referrer = (string) $request->headers->get('referer');
            $referrerHost = parse_url($referrer, PHP_URL_HOST) ?: null;
            $isExternal = $referrerHost !== null && $referrerHost !== $request->getHost();

            Visit::query()->create([
                'visit_date' => now(Visit::TIMEZONE)->toDateString(),
                'visitor_hash' => hash('sha256', $ipAddress.'|'.$request->userAgent()),
                'ip_address' => $ipAddress,
                'device' => $userAgent->device(),
                'os' => $userAgent->os(),
                'browser' => $userAgent->browser(),
                'referrer' => $isExternal ? Str::limit($referrer, 497) : null,
                'referrer_host' => $isExternal ? Str::limit($referrerHost, 252) : null,
                'language' => Str::of((string) $request->header('Accept-Language'))->before(',')->before(';')->limit(20, '')->toString() ?: null,
                'user_agent' => Str::limit((string) $request->userAgent(), 1000),
            ]);

            // The server has no cron, so old rows are cleared now and then from here.
            Lottery::odds(1, 100)->winner(fn () => Visit::query()
                ->where('visit_date', '<', now(Visit::TIMEZONE)->subMonths(Visit::RETENTION_MONTHS)->toDateString())
                ->delete())->choose();
        });
    }
}
