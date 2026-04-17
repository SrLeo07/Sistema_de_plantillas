<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Planilla extends Model
{
    protected $connection = 'oracle';
    protected $table = 'planillas';
    protected $primaryKey = 'id_planilla';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['periodo', 'fecha_generacion', 'estado'];

    public function detalles()
    {
        return $this->hasMany(DetallePlanilla::class, 'id_planilla');
    }
}