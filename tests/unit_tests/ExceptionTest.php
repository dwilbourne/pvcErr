<?php

declare(strict_types=1);

namespace pvcTests\err\unit_tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use pvc\err\Exception;
use pvc\interfaces\err\XCodeInterface;

#[CoversClass(Exception::class)]
class ExceptionTest extends TestCase
{
    protected XCodeInterface|MockObject $xCode;

    public static function metaDataDataProvider(): array
    {
        return [
            'single digits' => [1, 2, 3, 4, 1020304],
            'double digits' => [10, 20, 30, 40, 10203040],
            'zeros'         => [0, 0, 0, 0, 0],
            'mixed'         => [5, 15, 2, 12, 5150212],
        ];
    }

    public function setUp(): void
    {
        $this->xCode = $this->createMock(XCodeInterface::class);
    }

    public function testConstructorWithEmptyContext(): void
    {
        $msg = 'some message template';
        $this->xCode->method('messageTemplate')->willReturn($msg);
        $this->xCode->method('package')->willReturn(1);
        $this->xCode->method('errorCategory')->willReturn(2);
        $this->xCode->method('severity')->willReturn(3);
        $this->xCode->method('retryPolicy')->willReturn(4);

        $exception = new Exception($this->xCode);
        $this->assertEquals($msg, $exception->getMessage());
        $this->assertEquals(1020304, $exception->getCode());
    }

    public function testConstructorWithContext(): void
    {
        $template = 'Hello {name:%s}';
        $context = ['name' => 'World'];
        $expectedMsg = 'Hello World';

        $this->xCode->method('messageTemplate')->willReturn($template);
        $this->xCode->method('package')->willReturn(1);
        $this->xCode->method('errorCategory')->willReturn(2);
        $this->xCode->method('severity')->willReturn(3);
        $this->xCode->method('retryPolicy')->willReturn(4);

        $exception = new Exception($this->xCode, $context);
        $this->assertEquals($expectedMsg, $exception->getMessage());
    }

    public function testConstructorWithPreviousException(): void
    {
        $previous = new \Exception('previous exception');
        $this->xCode->method('messageTemplate')->willReturn('msg');
        $this->xCode->method('package')->willReturn(1);
        $this->xCode->method('errorCategory')->willReturn(2);
        $this->xCode->method('severity')->willReturn(3);
        $this->xCode->method('retryPolicy')->willReturn(4);

        $exception = new Exception($this->xCode, [], $previous);
        $this->assertSame($previous, $exception->getPrevious());
    }

    #[DataProvider('metaDataDataProvider')]
    public function testMetaData(
        int $package,
        int $category,
        int $severity,
        int $retry,
        int $expectedCode
    ): void {
        $this->xCode->method('messageTemplate')->willReturn('msg');
        $this->xCode->method('package')->willReturn($package);
        $this->xCode->method('errorCategory')->willReturn($category);
        $this->xCode->method('severity')->willReturn($severity);
        $this->xCode->method('retryPolicy')->willReturn($retry);

        $exception = new Exception($this->xCode);
        $this->assertEquals($expectedCode, $exception->getCode());
    }
}
