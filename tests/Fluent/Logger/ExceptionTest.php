<?php
namespace FluentTests\Logger;

use Fluent\Logger\Entity;
use Fluent\Logger\Exception;

class ExceptionTest extends \PHPUnit\Framework\TestCase
{
    public function testConstructorArgumentsAreExposed()
    {
        $entity   = new Entity("debug.test", array("abc" => "def"));
        $previous = new \RuntimeException("cause");

        $exception = new Exception($entity, "message", 42, $previous);

        $this->assertSame($entity, $exception->getEntity());
        $this->assertSame("message", $exception->getMessage());
        $this->assertSame(42, $exception->getCode());
        $this->assertSame($previous, $exception->getPrevious());
    }

    public function testPreviousIsOptional()
    {
        $exception = new Exception(new Entity("debug.test", array()));

        $this->assertNull($exception->getPrevious());
    }
}
