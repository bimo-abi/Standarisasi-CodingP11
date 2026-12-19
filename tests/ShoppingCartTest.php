<?php

declare(strict_types=1);

namespace Tests;

use App\ShoppingCart;
use InvalidArgumentException;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

class ShoppingCartTest extends TestCase
{
    private ShoppingCart $cart;

    protected function setUp(): void
    {
        $this->cart = new ShoppingCart();
    }

    // ===== addItem =====

    #[Test]
    public function shouldAddItemWhenValidItemGiven(): void
    {
        // Arrange
        $item = ['name' => 'Book', 'price' => 50000];

        // Act
        $this->cart->addItem($item);

        // Assert
        $this->assertCount(1, $this->cart->getItems());
        $this->assertSame('Book', $this->cart->getItems()[0]['name']);
    }

    #[Test]
    public function shouldIncrementQuantityWhenSameItemAddedTwice(): void
    {
        $this->cart->addItem(['name' => 'Book', 'price' => 50000]);
        $this->cart->addItem(['name' => 'Book', 'price' => 50000]);

        $this->assertSame(2, $this->cart->getItems()[0]['quantity']);
    }

    #[Test]
    public function shouldThrowErrorWhenItemHasNoName(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid item');

        $this->cart->addItem(['price' => 1000]);
    }

    #[Test]
    public function shouldThrowErrorWhenPriceIsNegative(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Price cannot be negative');

        $this->cart->addItem(['name' => 'X', 'price' => -1]);
    }

    // ===== removeItem =====

    #[Test]
    public function shouldRemoveItemWhenExistingNameGiven(): void
    {
        $this->cart->addItem(['name' => 'Book', 'price' => 50000]);

        $this->cart->removeItem('Book');

        $this->assertCount(0, $this->cart->getItems());
    }

    #[Test]
    public function shouldThrowErrorWhenRemovingNonExistentItem(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Item not found');

        $this->cart->removeItem('Ghost');
    }

    // ===== calculateSubtotal =====

    #[Test]
    public function shouldReturnZeroWhenCartIsEmpty(): void
    {
        $this->assertSame(0, $this->cart->calculateSubtotal());
    }

    #[Test]
    public function shouldSumPriceTimesQuantityForAllItems(): void
    {
        $this->cart->addItem(['name' => 'Book', 'price' => 50000, 'quantity' => 2]);
        $this->cart->addItem(['name' => 'Pen', 'price' => 10000]);

        $this->assertSame(110000, $this->cart->calculateSubtotal());
    }

    // ===== calculateTotal =====

    #[Test]
    public function shouldReturnSubtotalWhenNoDiscountAndNoTax(): void
    {
        $this->cart->addItem(['name' => 'Book', 'price' => 100000]);

        $this->assertSame(100000, $this->cart->calculateTotal());
    }

    #[Test]
    public function shouldApplyDiscountCorrectly(): void
    {
        $this->cart->addItem(['name' => 'Book', 'price' => 100000]);

        $this->assertSame(90000, $this->cart->calculateTotal(0.1));
    }

    #[Test]
    public function shouldApplyDiscountThenTaxCorrectly(): void
    {
        // 100000 * 0.9 = 90000, lalu 90000 * 1.11 = 99900
        $this->cart->addItem(['name' => 'Book', 'price' => 100000]);

        $this->assertSame(99900, $this->cart->calculateTotal(0.1, 0.11));
    }

    #[Test]
    public function shouldThrowErrorWhenDiscountOutOfRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid discount rate');

        $this->cart->calculateTotal(1.5);
    }

    #[Test]
    public function shouldThrowErrorWhenTaxOutOfRange(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid tax rate');

        $this->cart->calculateTotal(0.0, -0.1);
    }

    // ===== getItemCount =====

    #[Test]
    public function shouldReturnZeroWhenCartEmpty(): void
    {
        $this->assertSame(0, $this->cart->getItemCount());
    }

    #[Test]
    public function shouldSumAllQuantities(): void
    {
        $this->cart->addItem(['name' => 'A', 'price' => 1, 'quantity' => 3]);
        $this->cart->addItem(['name' => 'B', 'price' => 1, 'quantity' => 2]);

        $this->assertSame(5, $this->cart->getItemCount());
    }

    // ===== clear =====

    #[Test]
    public function shouldEmptyTheCart(): void
    {
        $this->cart->addItem(['name' => 'A', 'price' => 1]);

        $this->cart->clear();

        $this->assertCount(0, $this->cart->getItems());
    }
}
