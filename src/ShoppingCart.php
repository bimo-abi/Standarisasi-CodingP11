<?php

declare(strict_types=1);

namespace App;

use InvalidArgumentException;

class ShoppingCart
{
    private array $items = [];

    public function addItem(array $item): void
    {
        if (empty($item['name']) || !isset($item['price'])) {
            throw new InvalidArgumentException('Invalid item');
        }

        if ($item['price'] < 0) {
            throw new InvalidArgumentException('Price cannot be negative');
        }

        $quantity = $item['quantity'] ?? 1;

        foreach ($this->items as $index => $existing) {
            if ($existing['name'] === $item['name']) {
                $this->items[$index]['quantity'] += $quantity;
                return;
            }
        }

        $this->items[] = array_merge($item, ['quantity' => $quantity]);
    }

    public function removeItem(string $name): void
    {
        foreach ($this->items as $index => $item) {
            if ($item['name'] === $name) {
                unset($this->items[$index]);
                $this->items = array_values($this->items);
                return;
            }
        }

        throw new InvalidArgumentException('Item not found');
    }

    public function calculateSubtotal(): int
    {
        $subtotal = 0;

        foreach ($this->items as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        return $subtotal;
    }

    public function calculateTotal(float $discountRate = 0.0, float $taxRate = 0.0): int
    {
        if ($discountRate < 0 || $discountRate > 1) {
            throw new InvalidArgumentException('Invalid discount rate');
        }

        if ($taxRate < 0 || $taxRate > 1) {
            throw new InvalidArgumentException('Invalid tax rate');
        }

        $subtotal = $this->calculateSubtotal();
        $afterDiscount = $subtotal * (1 - $discountRate);

        return (int) round($afterDiscount * (1 + $taxRate));
    }

    public function getItemCount(): int
    {
        $count = 0;

        foreach ($this->items as $item) {
            $count += $item['quantity'];
        }

        return $count;
    }

    public function getItems(): array
    {
        return $this->items;
    }

    public function clear(): void
    {
        $this->items = [];
    }
}
