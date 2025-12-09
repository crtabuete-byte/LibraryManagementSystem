<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_number',
        'name',
        'course',
        'year_level',
        'email',
        'phone',
    ];

    public function borrows()
    {
        return $this->hasMany(BorrowReturn::class);
    }
}
