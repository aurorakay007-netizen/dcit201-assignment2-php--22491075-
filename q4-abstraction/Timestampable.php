/*  NAME: Affram Kelvin Augustine Selorm
STUDENT ID: 22491075
QUESTION: 4
*/

<?php

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on $date";
    }
}
