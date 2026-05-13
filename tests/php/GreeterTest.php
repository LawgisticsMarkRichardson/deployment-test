<?php

declare(strict_types=1);

namespace DeploymentTest\Tests;

use DeploymentTest\Greeter;
use PHPUnit\Framework\TestCase;

class GreeterTest extends TestCase
{
    private Greeter $greeter;

    protected function setUp(): void
    {
        $this->greeter = new Greeter();
    }

    public function testGreetReturnsFormattedGreeting(): void
    {
        $this->assertSame('Hello, Mark!', $this->greeter->greet('Mark'));
    }

    public function testGreetTrimesWhitespace(): void
    {
        $this->assertSame('Hello, Alice!', $this->greeter->greet('  Alice  '));
    }

    public function testGreetReturnsFallbackForEmptyString(): void
    {
        $this->assertSame('Hello, stranger!', $this->greeter->greet(''));
    }

    public function testGreetReturnsFallbackForWhitespaceOnly(): void
    {
        $this->assertSame('Hello, stranger!', $this->greeter->greet('   '));
    }

    public function testWordCountReturnsCorrectCount(): void
    {
        $this->assertSame(3, $this->greeter->wordCount('hello world foo'));
    }

    public function testWordCountReturnsZeroForEmptyString(): void
    {
        $this->assertSame(0, $this->greeter->wordCount(''));
    }

    public function testWordCountReturnsZeroForWhitespaceOnly(): void
    {
        $this->assertSame(0, $this->greeter->wordCount('   '));
    }
}
