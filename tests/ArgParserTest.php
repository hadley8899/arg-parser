<?php

declare(strict_types=1);

namespace RHDevelopment\ArgParser\Tests;

use PHPUnit\Framework\TestCase;
use RHDevelopment\ArgParser\ArgParser;
use RHDevelopment\ArgParser\Exceptions\InvalidArgumentException;

class ArgParserTest extends TestCase
{
    protected function setUp(): void
    {
        ArgParser::reset();
    }

    public function testFlagParsing(): void
    {
        ArgParser::option('verbose');

        $result = ArgParser::parse(['script.php', '--verbose']);

        $this->assertArrayHasKey('verbose', $result);
        $this->assertTrue($result['verbose']);
    }

    public function testRequiredFails(): void
    {
        ArgParser::option('name')->required();

        $this->expectException(InvalidArgumentException::class);
        ArgParser::parse(['script.php']);
    }

    public function testDefaultApplied(): void
    {
        ArgParser::option('count')->asInt()->default(5);

        $result = ArgParser::parse(['script.php']);

        $this->assertSame(5, $result['count']);
    }
}

