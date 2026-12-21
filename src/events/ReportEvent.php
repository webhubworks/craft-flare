<?php

namespace webhubworks\flare\events;

use craft\events\CancelableEvent;
use Spatie\FlareClient\Report;
use Throwable;

/**
 * Fired around every report the Flare client sends.
 *
 * On `FlareService::EVENT_BEFORE_REPORT`, set `$isValid` to `false` to drop the report.
 * On `FlareService::EVENT_AFTER_REPORT`, `$isValid` has no effect.
 */
class ReportEvent extends CancelableEvent
{
    /**
     * The reported exception or error. `null` for message reports, such as `Flare::reportMessage()`.
     */
    public ?Throwable $exception = null;

    /**
     * The report as it will be sent, including its `trackingUuid`.
     */
    public Report $report;
}
