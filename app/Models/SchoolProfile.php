<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'about',
    'vision',
    'mission',
    'logo_path',
    'curriculum',
    'education_programs',
    'contact_info',
    'spmb_info',
])]
class SchoolProfile extends Model
{
    protected function casts(): array
    {
        return [
            'education_programs' => 'array',
            'contact_info' => 'array',
            'spmb_info' => 'array',
        ];
    }
}
