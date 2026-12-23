<?php
declare(strict_types = 1);

namespace AdvancedJsonRpc\Tests;

class Target
{
    public ?self $nestedTarget = null;

    private array $calls = [];

    public function __construct(array &$calls)
    {
        $this->calls = &$calls;
    }

    public function someMethodWithoutArgs()
    {
        $this->calls[] = new MethodCall('someMethodWithoutArgs', func_get_args());
        return 'Hello World';
    }

    public function someMethodWithTypeHint(Argument $arg)
    {
        $this->calls[] = new MethodCall('someMethodWithTypeHint', func_get_args());
        return 'Hello World';
    }

    /**
     * @param Argument[] $arg
     */
    public function someMethodWithArrayParamTag($arg)
    {
        $this->calls[] = new MethodCall('someMethodWithArrayParamTag', func_get_args());
        return 'Hello World';
    }

    /**
     * @param null|Argument[] $arg
     */
    public function someMethodWithUnionTypeParamTag($arg)
    {
        $this->calls[] = new MethodCall('someMethodWithUnionTypeParamTag', func_get_args());
        return 'Hello World';
    }

    /**
     * @param Argument[] $args
     */
    public function someMethodWithArrayParamTagOnSecondArg(Argument $arg, array $args)
    {
        $this->calls[] = new MethodCall('someMethodWithArrayParamTagOnSecondArg', func_get_args());
        return 'Hello World';
    }

    /**
     * @param Argument[] $differentName
     */
    public function someMethodWithDifferentlyNamedParamTag(array $args)
    {
        $this->calls[] = new MethodCall('someMethodWithDifferentlyNamedParamTag', func_get_args());
        return 'Hello World';
    }

    public function someMethodWithDifferentlyTypedArgs(?string $arg1 = null, ?int $arg2 = null)
    {
        $this->calls[] = new MethodCall('someMethodWithDifferentlyTypedArgs', func_get_args());
        return 'Hello World';
    }
}
