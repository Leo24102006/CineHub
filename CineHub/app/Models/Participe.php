<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Participe extends Pivot
{
    use HasFactory;
    public $incrementing = false;
    protected $table = 'participes';
}
