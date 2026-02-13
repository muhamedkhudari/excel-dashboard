<?php
namespace App\Models\Modules\ExcelEngine\Services;
use App\Models\Modules\ExcelEngine\Dataset\Dataset;


class DatasetService
{
    public function createDataset(string $name, string $tableName): Dataset
    {
        return Dataset::create([
            'name' => $name,
            'table_name' => $tableName,
            'status' => 'processing',
        ]);
    }

    // هنا سنضيف لاحقًا:
    // - importExcelFile()
    // - detectColumnTypes()
    // - applyFilters()
    // - exportDataset()
}
