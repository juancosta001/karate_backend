<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sensei extends Model
{
    use HasFactory;
    protected $table = 'senseis'; // Nombre de la tabla en la base de datos
    protected $fillable = ['name', 'bio', 'image_url'];
}
