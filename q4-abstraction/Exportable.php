/*  NAME: Affram Kelvin Augustine Selorm
STUDENT ID: 22491075
QUESTION: 4
*/

<?php

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
