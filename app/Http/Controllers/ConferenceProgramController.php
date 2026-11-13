<?php

namespace App\Http\Controllers;

use DateTimeInterface;
use Illuminate\View\View;
use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ConferenceProgramController extends Controller
{
    public function __invoke(): View
    {
        $workbook = IOFactory::load(base_path('Conference Programe_V5.xlsx'));
        $sheets = [];

        foreach ($workbook->getWorksheetIterator() as $worksheet) {
            $rows = [];
            $highestRow = $worksheet->getHighestDataRow();
            $highestColumn = min($worksheet->getHighestDataColumn(), 'F');

            for ($rowNumber = 1; $rowNumber <= $highestRow; $rowNumber++) {
                $values = [];
                $rawValues = [];

                foreach (range('A', $highestColumn) as $column) {
                    $cell = $worksheet->getCell($column.$rowNumber);
                    $rawValues[] = $cell->getValue();
                    $values[] = $this->displayValue($cell);
                }

                if (collect($values)->every(fn ($value) => $value === '')) {
                    continue;
                }

                $rows[] = [
                    'number' => $rowNumber,
                    'values' => $values,
                    'kind' => $this->rowKind($worksheet, $rowNumber, $rawValues),
                ];
            }

            $columnCount = collect($rows)
                ->flatMap(fn (array $row) => collect($row['values'])
                    ->map(fn (string $value, int $index) => $value !== '' ? $index + 1 : 0))
                ->max() ?: 1;

            $rows = collect($rows)
                ->map(function (array $row) use ($columnCount) {
                    $row['values'] = array_slice($row['values'], 0, $columnCount);

                    return $row;
                })
                ->all();

            $sheets[] = [
                'name' => $worksheet->getTitle(),
                'label' => $this->sheetLabel($worksheet->getTitle()),
                'rows' => $rows,
                'column_count' => $columnCount,
            ];
        }

        $workbook->disconnectWorksheets();

        return view('conference.program', compact('sheets'));
    }

    private function displayValue(Cell $cell): string
    {
        $rawValue = $cell->getValue();

        if ($rawValue === null) {
            return '';
        }

        if ($rawValue instanceof DateTimeInterface) {
            return $rawValue->format($rawValue->format('H:i:s') === '00:00:00' ? 'F j, Y' : 'H:i');
        }

        if (is_numeric($rawValue) && Date::isDateTime($cell)) {
            $date = Date::excelToDateTimeObject($rawValue);

            return $date->format($date->format('H:i:s') === '00:00:00' ? 'F j, Y' : 'H:i');
        }

        return trim(str_replace(["\r\n", "\r"], "\n", $cell->getFormattedValue()));
    }

    private function rowKind(Worksheet $worksheet, int $rowNumber, array $values): string
    {
        $first = $values[0] ?? null;
        $firstText = is_string($first) ? trim($first) : '';

        if ($this->isDateOnlyValue($worksheet->getCell('A'.$rowNumber), $first)) {
            return 'date';
        }

        if (strcasecmp($firstText, 'From') === 0) {
            return 'header';
        }

        if ($firstText !== '' && preg_match('/^Session chair:/i', $firstText)) {
            return 'meta';
        }

        if ($firstText !== '' && preg_match('/^(December|January|February|March|April|May|June|July|August|September|October|November)\s/i', $firstText)) {
            return 'meta';
        }

        if ($firstText !== '' && ! is_numeric($first) && empty($values[1]) && empty($values[2])) {
            return 'section';
        }

        if (($values[3] ?? null) !== null && $first === null) {
            return 'note';
        }

        return 'item';
    }

    private function isDateOnlyValue(Cell $cell, mixed $value): bool
    {
        if (! Date::isDateTime($cell)) {
            return false;
        }

        if (is_numeric($value)) {
            // Excel stores time-only values as fractions below 1 and calendar
            // dates as serial values of 1 or greater.
            return (float) $value >= 1;
        }

        return $value instanceof DateTimeInterface
            && $value->format('H:i:s') === '00:00:00';
    }

    private function sheetLabel(string $name): string
    {
        return match ($name) {
            'General Programe' => 'General Program',
            'Parallel Sessions-Morning 9.12' => 'Morning · Dec 9',
            'Parallel SS-Aternoon 9.12' => 'Afternoon · Dec 9',
            'Parallel Sessions-Morning 10.12' => 'Morning · Dec 10',
            default => $name,
        };
    }
}
