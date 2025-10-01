<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Projects extends Model
{
    use HasFactory;

    protected $table = 'construct';

    protected $fillable = [
        'project_code',
        'name',
        'status',
        'start_date',
    ];
}
