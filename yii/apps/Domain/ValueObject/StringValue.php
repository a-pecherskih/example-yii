<?php

namespace app\apps\Domain\ValueObject;

use yii\base\InvalidArgumentException;

class StringValue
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
        if (empty($value)) {
            throw new InvalidArgumentException('Строка не должна быть пустой');
        }
    }
}