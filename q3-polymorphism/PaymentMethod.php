/*  NAME: Affram Kelvin Augustine Selorm
STUDENT ID: 22491075
QUESTION: 3
*/

<?php

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
