<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Puesto extends Model
{
    protected $connection = 'oracle';
    protected $table = 'puestos';
    protected $primaryKey = 'id_puesto';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['nombre', 'salario_base', 'id_departamento'];

    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'id_departamento');
    }

    public function empleados()
    {
        return $this->hasMany(Empleado::class, 'id_puesto');
    }
}