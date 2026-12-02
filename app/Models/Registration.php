<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'registration_code',
    'education_level',
    'student_name',
    'student_identifier',
    'birth_place',
    'birth_date',
    'gender',
    'parent_guardian_name',
    'phone',
    'email',
    'address',
    'previous_school',
    'status',
    'admin_notes',
])]
class Registration extends Model
{
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'student_identifier' => 'encrypted',
        ];
    }
}
