<?php

declare(strict_types=1);

namespace RHDevelopment\ArgParser;

use RHDevelopment\ArgParser\Exceptions\InvalidArgumentException;

class ArgParser
{
    /** @var Option[] */
    private static array $options = [];

    /** Reset internal option registry (useful for tests). */
    public static function reset(): void
    {
        self::$options = [];
    }

    public static function option(string $name): Option
    {
        if (!isset(self::$options[$name])) {
            self::$options[$name] = new Option($name);
        }

        return self::$options[$name];
    }

    /**
     * Parse argv and return associative array of option => value
     * Supports:
     * - --name=value
     * - --flag (boolean true)
     * - --no-name (sets name to false)
     *
     * @param string[]|null $argv
     * @return array<string,mixed>
     */
    public static function parse(array $argv = null): array
    {
        // Use global $argv if not provided
        if ($argv === null) {
            $argv = $GLOBALS['argv'] ?? [];
        }

        $values = [];

        // skip script name
        $tokens = count($argv) > 0 ? array_slice($argv, 1) : [];

        foreach ($tokens as $token) {
            if (strpos($token, '--') === 0) {
                $nameValue = substr($token, 2);

                // handle --no-name to unset boolean flags
                if (strpos($nameValue, 'no-') === 0) {
                    $key = substr($nameValue, 3);
                    $values[$key] = false;
                } elseif (strpos($nameValue, '=') !== false) {
                    list($key, $val) = explode('=', $nameValue, 2);
                    $values[$key] = $val;
                } else {
                    // bare flag -> true
                    $values[$nameValue] = true;
                }
            }
        }

        // apply defaults, types and required checks
        foreach (self::$options as $name => $option) {
            if (array_key_exists($name, $values)) {
                $raw = $values[$name];
            } else {
                if ($option->hasDefault()) {
                    $raw = $option->getDefault();
                } else {
                    $raw = null;
                }
            }

            if ($raw === null && $option->isRequired()) {
                throw new InvalidArgumentException("Required option '--$name' is missing");
            }

            // apply casting
            if ($raw !== null) {
                if ($option->getType() === 'int') {
                    if ($raw === true || $raw === false) {
                        // booleans not valid ints
                        throw new InvalidArgumentException("Option '--$name' expects an integer");
                    }
                    $raw = (int)$raw;
                } elseif ($option->getType() === 'string') {
                    if ($raw === true || $raw === false) {
                        $raw = $raw ? '1' : '0';
                    } else {
                        $raw = (string)$raw;
                    }
                }
            }

            $values[$name] = $raw;
        }

        return $values;
    }

    /**
     * Prompt the user for input on STDIN. Returns the trimmed string or the default when provided
     * if input is empty. This is a convenience helper for small interactive scripts.
     *
     * Example:
     * $name = ArgParser::prompt('Enter name', 'guest');
     *
     * @param string $message
     * @param mixed $default
     * @return string
     */
    public static function prompt(string $message, $default = null): string
    {
        // Ensure we have a readable stream
        $stdin = defined('STDIN') ? STDIN : fopen('php://stdin', 'r');

        $display = $message;
        if ($default !== null) {
            $display .= ' [' . $default . ']';
        }
        $display .= ': ';

        // Write prompt to STDOUT
        fwrite(STDOUT, $display);

        $line = fgets($stdin);
        if ($line === false) {
            // Treat as empty input
            return $default !== null ? (string)$default : '';
        }

        $val = trim($line);
        if ($val === '' && $default !== null) {
            return (string)$default;
        }

        return $val;
    }

    /**
     * Pause the script. If $seconds is null, waits for the user to press Enter.
     * If $seconds is provided, sleeps for that many seconds.
     *
     * @param int|null $seconds
     * @param string $message
     * @return void
     */
    public static function pause(?int $seconds = null, string $message = 'Press Enter to continue'): void
    {
        if ($seconds === null) {
            // Wait for Enter
            $stdin = defined('STDIN') ? STDIN : fopen('php://stdin', 'r');
            fwrite(STDOUT, $message . PHP_EOL);
            fgets($stdin);
            return;
        }

        if ($seconds > 0) {
            sleep($seconds);
        }
    }
}
