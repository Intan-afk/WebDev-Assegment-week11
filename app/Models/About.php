<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class About extends Model
{
    use HasFactory;

    protected $table = 'table_about';

    protected $fillable = ['name', 'role', 'description', 'skill', 'image'];
}