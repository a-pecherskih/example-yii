<?php

namespace app\apps\Domain\ValueObject;

use yii\base\InvalidArgumentException;

class UrlValue
{
    private string $value;

    public function __construct(string $value)
    {
        $this->assertValidate($value);

        if (!str_starts_with($value, 'http') && !str_starts_with($value, '/')) {
            $value = '/' . $value;
        }
        $this->value = $value;
    }

    public function getValue(): string
    {
        return $this->value;
    }

    private function assertValidate(string $value): void
    {
        if (empty($value)) {
            throw new InvalidArgumentException('Empty url');
        }
    }
}