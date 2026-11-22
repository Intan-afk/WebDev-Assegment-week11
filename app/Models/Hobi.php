<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Hobi extends Model
{
    use HasFactory;
    protected $table = 'table_hobi';

    protected $fillable = ['nama', 'gambar', 'deskripsi'];
}
