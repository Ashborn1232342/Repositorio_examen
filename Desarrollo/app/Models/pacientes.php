<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Atencion;
class Paciente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_completo',
        'numero_identidad',
        'telefono',
        'correo_electronico',
        'direccion',
        'codigo_interno',
    ];

    public function atenciones()
    {
        return $this->hasMany(Atencion::class);
    }
}
