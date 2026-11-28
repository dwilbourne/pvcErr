<?php

declare(strict_types=1);

namespace pvcTests\err\unit_tests;

use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use pvc\err\XMsgFormatter;

#[CoversClass(XMsgFormatter::class)]
class XMsgFormatterTest extends TestCase
{
    public static function successfulFormatDataProvider(): array
    {
        return [
            'string specifier'    => [
                'Hello {name:%s}',
                ['name' => 'World'],
                'Hello World'
            ],
            'integer specifier'   => [
                'Age: {age:%d}',
                ['age' => 25],
                'Age: 25'
            ],
            'float specifier'     => [
                'Price: {price:%.2f}',
                ['price' => 19.99],
                'Price: 19.99'
            ],
            'omitted specifier'   => [
                'User: {user}',
                ['user' => 'jdoe'],
                'User: jdoe'
            ],
            'multiple specifiers' => [
                'Gateway {gateway:%s} timed out after {ms:%d} ms (fee: {fee:%.2f}).',
                ['gateway' => 'Stripe', 'ms' => 5000, 'fee' => 1.5],
                'Gateway Stripe timed out after 5000 ms (fee: 1.50).'
            ],
            'no placeholders'     => [
                'Static message',
                [],
                'Static message'
            ],
        ];
    }

    public static function invalidTemplateDataProvider(): array
    {
        return [
            'unsupported specifier %x'         => [
                'Value: {val:%x}',
                ['val' => 10]
            ],
            'unsupported specifier %f'         => [
                'Value: {val:%f}',
                ['val' => 10.5]
            ],
            'unsupported positional specifier' => [
                'Value: {val:%1$s}',
                ['val' => 'test']
            ],
        ];
    }

    #[DataProvider('successfulFormatDataProvider')]
    public function testFormatSuccess(
        string $template,
        array $context,
        string $expected
    ): void {
        $this->assertEquals(
            $expected,
            XMsgFormatter::format($template, $context)
        );
    }

    #[DataProvider('invalidTemplateDataProvider')]
    public function testFormatThrowsExceptionOnInvalidSpecifier(
        string $template,
        array $context
    ): void {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'contains an invalid or unsupported format specifier'
        );
        XMsgFormatter::format($template, $context);
    }

    public function testFormatThrowsExceptionOnMissingContextKey(): void
    {
        $template = 'Hello {name}';
        $context = ['age' => 25];
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'Missing required exception message parameter "{name}"'
        );
        XMsgFormatter::format($template, $context);
    }

    public function testFormatThrowsExceptionOnParameterCountMismatch(): void
    {
        $template = 'Hello {name}';
        $context = ['name' => 'World', 'unused' => 'data'];
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage(
            'Parameter count mismatch: template expects 1 parameter(s), got 2. Unused parameter(s): unused.'
        );
        XMsgFormatter::format($template, $context);
    }

    public function testFormatThrowsRuntimeExceptionOnPregError(): void
    {
        $template = 'Hello {name}';
        $context = ['name' => 'World'];

        $originalLimit = ini_get('pcre.backtrack_limit');
        ini_set('pcre.backtrack_limit', '1');

        try {
            $this->expectException(\RuntimeException::class);
            $this->expectExceptionMessage(
                'Failed to parse exception message template.'
            );
            XMsgFormatter::format($template, $context);
        } finally {
            ini_set('pcre.backtrack_limit', $originalLimit);
        }
    }
}
