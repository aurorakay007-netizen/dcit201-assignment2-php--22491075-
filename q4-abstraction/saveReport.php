/*  NAME: Affram Kelvin Augustine Selorm
STUDENT ID: 22491075
QUESTION: 4
*/

<?php

require_once 'Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    if (!is_dir('output')) {
        mkdir('output');
    }

    $path = "output/$basename." . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return $path;
}
