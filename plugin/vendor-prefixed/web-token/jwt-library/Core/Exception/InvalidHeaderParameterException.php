<?php

declare(strict_types=1);

namespace TKJournal\Vendor\Jose\Component\Core\Exception;

/**
 * Thrown when a JOSE header parameter needed to process a token is missing or has an unexpected value.
 *
 * Header checkers report their own failures with TKJournal\Vendor\Jose\Component\Checker\InvalidHeaderException.
 */
class InvalidHeaderParameterException extends InvalidArgumentException
{
}
