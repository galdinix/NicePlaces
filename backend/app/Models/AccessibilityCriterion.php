<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AccessibilityCriterion extends Model
{
    use HasFactory;

    protected $table = 'accessibility_criteria';

    protected $fillable = [
        'name',
        'type', // fisica, visual, auditiva, intelectual
    ];
}
