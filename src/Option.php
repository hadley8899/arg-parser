<?php

declare(strict_types=1);

namespace RHDevelopment\ArgParser;

class Option
{
    private string $name;
    private bool $required = false;
    private $default = null;
    private $type = null;

    public function __construct(string $name)
    {
        $this->name = $name;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function required(): self
    {
        $this->required = true;
        return $this;
    }

    public function asInt(): self
    {
        $this->type = 'int';
        return $this;
    }

    public function asString(): self
    {
        $this->type = 'string';
        return $this;
    }

    public function default($value): self
    {
        $this->default = $value;
        return $this;
    }

    public function isRequired(): bool
    {
        return $this->required;
    }

    public function hasDefault(): bool
    {
        return $this->default !== null;
    }

    public function getDefault()
    {
        return $this->default;
    }

    public function getType()
    {
        return $this->type;
    }
}

