<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model
{
    protected $connection = 'oracle';
    protected $table = 'empleados';
    protected $primaryKey = 'id_empleado';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'nombre', 'apellido', 'dpi',
        'fecha_nacimiento', 'fecha_ingreso',
        'id_puesto', 'estado'
    ];

    public function puesto()
    {
        return $this->belongsTo(Puesto::class, 'id_puesto');
    }

    public function asistencias()
    {
        return $this->hasMany(Asistencia::class, 'id_empleado');
    }
}