<?php

declare(strict_types=1);

namespace TKJournal\Vendor\Jose\Component\Checker;

use DateTimeImmutable;
use TKJournal\Vendor\Psr\Clock\ClockInterface;

/**
 * @internal
 */
final class InternalClock implements ClockInterface
{
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable();
    }
}
