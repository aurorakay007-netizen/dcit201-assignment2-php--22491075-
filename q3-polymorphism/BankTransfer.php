/*  NAME: Affram Kelvin Augustine Selorm
STUDENT ID: 22491075
QUESTION: 3
*/

<?php

require_once 'PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(private string $bankName)
    {
    }

    public function getName(): string
    {
        return "Bank Transfer ({$this->bankName})";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}
