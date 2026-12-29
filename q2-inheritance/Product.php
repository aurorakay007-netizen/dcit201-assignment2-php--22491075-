/*  NAME: Affram Kelvin Augustine Selorm
    STUDENT ID: 22491075
    QUESTION: 2
*/

<?php

class Product
{
    public function __construct (protected string $name, protected float $price, private string $sku) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    public function getSummary(): string
    {
        return "{$this->name} ({$this->sku}) - GHS " . number_format($this->price, 2);
    }

    public function applyDiscount(float $percent): void
    {
        if (!($percent >= 0 && $percent <= 100)) {
            throw new InvalidArgumentException('Discount must be from 0 to 100');
        }
        $this->price -= $this->price * $percent / 100;
    }
}
