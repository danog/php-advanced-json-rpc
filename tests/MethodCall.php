<?php
declare(strict_types = 1);

namespace AdvancedJsonRpc\Tests;

class MethodCall
{
    public function __construct(
        public string $method,
        public array $args,
    ) {
    }
}
