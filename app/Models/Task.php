<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    // This line tells Laravel it's safe to insert data into these columns
    protected $fillable = ['title', 'is_completed'];
}