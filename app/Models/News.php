<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $table = 'news'; // Nombre de la tabla en la base de datos
    protected $fillable = ['title', 'content', 'order', 'status'];
}
