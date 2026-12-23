<?php
declare(strict_types = 1);

namespace AdvancedJsonRpc\Tests;

use StdClass;
use PHPUnit\Framework\TestCase;
use AdvancedJsonRpc\{Dispatcher, Request};

final class DispatcherTest extends TestCase
{
    private array $calls;
    private array $callsOfNestedTarget;
    private Dispatcher $dispatcher;

    public function setUp(): void
    {
        $this->calls = [];
        $this->callsOfNestedTarget = [];
        $target = new Target($this->calls);
        $target->nestedTarget = new Target($this->callsOfNestedTarget);
        $this->dispatcher = new Dispatcher($target);
    }

    public function testCallMethodWithoutArgs(): void
    {
        $result = $this->dispatcher->dispatch((string)new Request(1, 'someMethodWithoutArgs'));
        $this->assertEquals('Hello World', $result);
        $this->assertEquals([new MethodCall('someMethodWithoutArgs', [])], $this->calls);
    }

    public function testCallMethodWithTypeHintWithPositionalArgs(): void
    {
        $result = $this->dispatcher->dispatch((string)new Request(1, 'someMethodWithTypeHint', [new Argument('whatever')]));
        $this->assertEquals('Hello World', $result);
        $this->assertEquals([new MethodCall('someMethodWithTypeHint', [new Argument('whatever')])], $this->calls);
    }

    public function testCallMethodWithTypeHintWithNamedArgs(): void
    {
        $result = $this->dispatcher->dispatch((string)new Request(1, 'someMethodWithTypeHint', ['arg' => new Argument('whatever')]));
        $this->assertEquals('Hello World', $result);
        $this->assertEquals([new MethodCall('someMethodWithTypeHint', [new Argument('whatever')])], $this->calls);
    }

    public function testCallMethodWithArrayParamTag(): void
    {
        $result = $this->dispatcher->dispatch((string)new Request(1, 'someMethodWithArrayParamTag', ['arg' => [new Argument('whatever')]]));
        $this->assertEquals('Hello World', $result);
        $this->assertEquals([new MethodCall('someMethodWithArrayParamTag', [[new Argument('whatever')]])], $this->calls);
    }

    public function testCallMethodWithArrayParamTagOnSecondArg(): void
    {
        $result = $this->dispatcher->dispatch((string)new Request(1, 'someMethodWithArrayParamTagOnSecondArg', ['arg' => new Argument('first'), 'args' => [new Argument('second')]]));
        $this->assertEquals('Hello World', $result);
        $this->assertEquals([new MethodCall('someMethodWithArrayParamTagOnSecondArg', [new Argument('first'), [new Argument('second')]])], $this->calls);
    }

    public function testCallMethodWithDifferentlyNamedParamTag(): void
    {
        $result = $this->dispatcher->dispatch((string)new Request(1, 'someMethodWithDifferentlyNamedParamTag', ['args' => [new Argument('whatever')]]));
        $this->assertEquals('Hello World', $result);
        $this->assertEquals([new MethodCall('someMethodWithDifferentlyNamedParamTag', [[new Argument('whatever')]])], $this->calls);
    }

    public function testCallMethodWithMissingArgument(): void
    {
        $result = $this->dispatcher->dispatch((string)new Request(1, 'someMethodWithDifferentlyTypedArgs', ['arg2' => 0]));
        $this->assertEquals('Hello World', $result);
        $this->assertEquals([new MethodCall('someMethodWithDifferentlyTypedArgs', [0 => null, 1 => 0])], $this->calls);
    }

    /*public function testCallMethodWithMixedParam()
    {
        $result = $this->dispatcher->dispatch((string)new Request(1, 'someMethodWithMixedTypeParam', ['arg' => new Argument('whatever')]));
        $this->assertEquals('Hello World', $result);
        $this->assertIsObject($this->calls[0]->args[0]);
        $this->assertEquals($this->calls, [new MethodCall('someMethodWithMixedTypeParam', [0 => $this->calls[0]->args[0]])]);
    }*/

    public function testCallMethodWithUnionTypeParamTag(): void
    {
        $result = $this->dispatcher->dispatch((string)new Request(1, 'someMethodWithUnionTypeParamTag', ['arg' => [new Argument('whatever')]]));
        $this->assertEquals('Hello World', $result);
        $this->assertEquals([new MethodCall('someMethodWithUnionTypeParamTag', [[new Argument('whatever')]])], $this->calls);
    }

    public function testCallMethodWithTypeHintWithNamedArgsOnNestedTarget(): void
    {
        $result = $this->dispatcher->dispatch((string)new Request(1, 'nestedTarget->someMethodWithTypeHint', ['arg' => new Argument('whatever')]));
        $this->assertEquals('Hello World', $result);
        $this->assertEquals([], $this->calls);
        $this->assertEquals([new MethodCall('someMethodWithTypeHint', [new Argument('whatever')])], $this->callsOfNestedTarget);
    }


}
