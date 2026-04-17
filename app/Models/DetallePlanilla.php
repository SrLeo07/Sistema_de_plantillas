<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePlanilla extends Model
{
    protected $connection = 'oracle';
    protected $table = 'detalle_planilla';
    protected $primaryKey = 'id_detalle';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_planilla', 'id_empleado', 'salario_base',
        'bonificacion_incentivo', 'igss_empleado',
        'igss_patronal', 'isr', 'bono14',
        'aguinaldo', 'vacaciones', 'salario_neto'
    ];

    public function empleado()
    {
        return $this->belongsTo(Empleado::class, 'id_empleado');
    }
}