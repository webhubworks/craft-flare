<?php

namespace webhubworks\flare\middleware;

use Closure;
use Spatie\FlareClient\FlareMiddleware\FlareMiddleware;
use Spatie\FlareClient\ReportFactory;
use webhubworks\flare\CraftFlare;

/**
 * Hands the reported throwable to `FlareService`, so its report events can carry it.
 *
 * The client's report filter only receives the finished `Report`, which keeps the exception's
 * class and message but not the object itself. Middleware runs while the report is built,
 * right before that filter, and is the only hook that sees the throwable for every report.
 */
class RememberThrowable implements FlareMiddleware
{
    public function handle(ReportFactory $report, Closure $next): ReportFactory
    {
        CraftFlare::getInstance()?->flare->rememberThrowable($report->throwable);

        return $next($report);
    }
}
