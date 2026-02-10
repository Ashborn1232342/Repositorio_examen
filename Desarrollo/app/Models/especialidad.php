<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Profesional;
class Especialidad extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_especialidad',
        'descripcion',
    ];

    public function profesionales()
    {
        return $this->belongsToMany(Profesional::class, 'profesional_especialidad');
    }
}
