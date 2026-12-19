<?php

declare(strict_types=1);

namespace TKJournal\Vendor\Jose\Component\Checker;

use TKJournal\Vendor\Jose\Component\Core\Exception\JoseException;

/**
 * Represents an interface for claim exceptions.
 *
 * This interface extends from the JoseException interface, allowing
 * the claim exceptions to be caught with any other exception of this library.
 */
interface ClaimExceptionInterface extends JoseException
{
}
