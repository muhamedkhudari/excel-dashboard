<?php

namespace App\Models\Modules\ExcelEngine\Dataset;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dataset extends Model
{
    protected $fillable = ['name', 'table_name', 'status'];

    public function columns(): HasMany
    {
        return $this->hasMany(DatasetColumn::class);
    }
}
