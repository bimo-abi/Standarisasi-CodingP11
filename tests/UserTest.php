<?php

declare(strict_types=1);

namespace Tests;

use App\User;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    private User $user;

    protected function setUp(): void
    {
        // Arrange
        $this->user = new User('John', 'john@test.com', 25);
    }

    #[Test]
    public function shouldReturnCorrectNameWhenCreatedWithValidData(): void
    {
        // Act & Assert
        $this->assertSame('John', $this->user->getName());
    }

    #[Test]
    public function shouldReturnCorrectEmailWhenCreatedWithValidData(): void
    {
        $this->assertSame('john@test.com', $this->user->getEmail());
    }

    #[Test]
    public function shouldReturnCorrectAgeWhenCreatedWithValidData(): void
    {
        $this->assertSame(25, $this->user->getAge());
    }

    #[Test]
    public function shouldThrowErrorWhenNameIsEmpty(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Name required');

        new User('', 'a@b.com', 25);
    }

    #[Test]
    public function shouldThrowErrorWhenNameIsOnlyWhitespace(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Name required');

        new User(' ', 'a@b.com', 25);
    }

    #[Test]
    public function shouldThrowErrorWhenEmailIsInvalid(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid email');

        new User('John', 'invalid', 25);
    }

    #[Test]
    public function shouldThrowErrorWhenEmailIsEmpty(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid email');

        new User('John', '', 25);
    }

    #[Test]
    public function shouldThrowErrorWhenAgeIsNegative(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid age');

        new User('John', 'a@b.com', -1);
    }

    #[Test]
    public function shouldThrowErrorWhenAgeExceeds150(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid age');

        new User('John', 'a@b.com', 200);
    }

        #[Test]
    public function shouldFailIntentionally(): void
    {
        $this->assertSame(2, 1);
    }
}
