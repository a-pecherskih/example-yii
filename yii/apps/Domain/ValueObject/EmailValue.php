<?php

namespace app\apps\Domain\ValueObject;

use app\exceptions\WrongEmailException;

class EmailValue
{
    private string $value;

    public function __construct(string $value)
    {
        $this->assertValidate($value);

        $this->value = $value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    private function assertValidate(string $value): void
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new WrongEmailException("Неверный формат Email " . $value);
        }
    }
}