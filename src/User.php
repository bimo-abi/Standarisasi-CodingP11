<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;

class User
{
    private string $name;
    private string $email;
    private int $age;

    public function __construct(string $name, string $email, int $age)
    {
        if (trim($name) === '') {
            throw new InvalidArgumentException('Name required');
        }

        if (!preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $email)) {
            throw new InvalidArgumentException('Invalid email');
        }

        if ($age < 0 || $age > 150) {
            throw new InvalidArgumentException('Invalid age');
        }

        $this->name = $name;
        $this->email = $email;
        $this->age = $age;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getAge(): int
    {
        return $this->age;
    }
}
