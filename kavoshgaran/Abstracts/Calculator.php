<?php

namespace Kavoshgaran\Abstracts;

use Kavoshgaran\Interfaces\CalculatorInterface;

abstract class Calculator implements CalculatorInterface
{
    protected int $error = self::NO_ERROR;
    protected string $dependency_error_msg = self::NO_ERROR_MESSAGE;
    protected $value = null;

    protected function __construct($value, int $error = self::NO_ERROR, string $dependency_error_msg = self::NO_ERROR_MESSAGE)
    {
        $this->value = $value;
        $this->error = $error;
        $this->dependency_error_msg = $dependency_error_msg;
    }

    abstract public function getValue();

    public function hasError(): bool
    {
        return $this->error != self::NO_ERROR;
    }

    public function getErrorMessage(): string
    {
        if ($this->error == self::DEPENDENCY_ERROR) return $this->dependency_error_msg;

        return self::NO_ERROR_MESSAGE;
    }
}
