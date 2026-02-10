<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Atencion;
use App\Models\Especialidad;
class Profesional extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_completo',
        'numero_identidad',
        'telefono',
        'correo_electronico',
    ];

    public function atenciones()
    {
        return $this->hasMany(Atencion::class);
    }

    public function especialidades()
    {
        return $this->belongsToMany(Especialidad::class, 'profesional_especialidad');
    }
}
