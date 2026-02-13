<?php

namespace App\Modules\ExcelEngine\Import;

use App\Modules\ExcelEngine\Dataset\Dataset;

class ImportService
{
    public function importDatasetFile(Dataset $dataset, string $filePath)
    {
        // سيتم إضافة الكود خطوة خطوة
    }

    protected function detectColumnType(array $values)
    {
        $numCount = 0;
        $dateCount = 0;
        $boolCount = 0;
        $total = count($values);

        foreach ($values as $v) {
            if (is_numeric($v)) $numCount++;
            elseif (strtotime($v) !== false) $dateCount++;
            elseif (in_array(strtolower($v), ['true', 'false', '1', '0'])) $boolCount++;
        }

        if ($numCount / $total > 0.8) return 'number';
        if ($dateCount / $total > 0.8) return 'date';
        if ($boolCount / $total > 0.8) return 'boolean';
        return 'string';
    }
}
