/*  NAME: Affram Kelvin Augustine Selorm
STUDENT ID: 22491075
QUESTION: 4
*/

<?php

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    protected function formatHeader(array $columns): string
    {
        $divider = array_fill(0, count($columns), '---');

        return "# {$this->title}\n\n"
            . $this->formatRow($columns) . "\n"
            . $this->formatRow($divider);
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(fn ($value) => str_replace('|', '\|', (string) $value), $row);

        return '| ' . implode(' | ', $values) . ' |';
    }
}
