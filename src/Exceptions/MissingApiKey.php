<?php

declare(strict_types=1);

namespace AddressZen\Exceptions;

use InvalidArgumentException;

/**
 * A client was created with no API key, or an empty one.
 */
final class MissingApiKey extends InvalidArgumentException implements AddressZenException
{
    public function __construct()
    {
        parent::__construct('An API key is required. Pass it to AddressZen::client() or Factory::withApiKey().');
    }
}
