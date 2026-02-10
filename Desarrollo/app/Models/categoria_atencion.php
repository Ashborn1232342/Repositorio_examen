<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Atencion;
class CategoriaAtencion extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre_categoria',
    ];

    public function atenciones()
    {
        return $this->hasMany(Atencion::class);
    }
}
