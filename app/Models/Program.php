<?php

namespace App\Models;

use Database\Factories\ProgramFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'slug', 'degree', 'accreditation', 'description', 'image'])]
class Program extends Model
{
    /** @use HasFactory<ProgramFactory> */
    use HasFactory;
}
