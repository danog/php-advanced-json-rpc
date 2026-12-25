<?php
declare(strict_types = 1);

namespace AdvancedJsonRpc\Tests;

/**
 * Serves as type hint for arguments
 */
class Argument
{
    public function __construct(
        public ?string $aProperty = null,
    ) {
    }
}
