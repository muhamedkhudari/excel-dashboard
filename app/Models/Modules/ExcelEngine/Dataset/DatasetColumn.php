<?php

namespace App\Models\Modules\ExcelEngine\Dataset;

use Illuminate\Database\Eloquent\Model;

class DatasetColumn extends Model
{
    protected $fillable = ['dataset_id', 'name', 'type', 'filterable', 'editable', 'exportable'];

    public function dataset(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Dataset::class);
    }
}
