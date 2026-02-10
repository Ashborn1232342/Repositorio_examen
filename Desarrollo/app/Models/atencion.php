<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Paciente;
use App\Models\Profesional;
use App\Models\CategoriaAtencion;
class Atencion extends Model
{
    use HasFactory;

    protected $fillable = [
        'paciente_id',
        'profesional_id',
        'categoria_id',
        'fecha',
        'hora',
        'motivo',
    ];

    public function paciente()
    {
        return $this->belongsTo(Paciente::class);
    }

    public function profesional()
    {
        return $this->belongsTo(Profesional::class);
    }

    public function categoria()
    {
        return $this->belongsTo(CategoriaAtencion::class);
    }
}
