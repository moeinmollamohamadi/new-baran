<?php

namespace Kavoshgaran\Interfaces;

interface CalculatorInterface
{
    public const NO_ERROR_MESSAGE = '';
    public const NO_ERROR = 0;
    public const DEPENDENCY_ERROR = 100;

    public function getValue();

    public function getErrorMessage(): string;

    public function hasError(): bool;
}
