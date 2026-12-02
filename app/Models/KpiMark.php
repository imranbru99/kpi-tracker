<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiMark extends Model
{
    protected $table = 'kpi_marks';

    protected $fillable = ['kpi', 'week_of', 'target', 'actual'];

    protected $casts = ['week_of' => 'date', 'target' => 'decimal:2', 'actual' => 'decimal:2'];
}
