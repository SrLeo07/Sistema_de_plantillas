<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departamento extends Model
{
    protected $connection = 'oracle';
    protected $table = 'departamentos';
    protected $primaryKey = 'id_departamento';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = ['nombre', 'descripcion'];

    public function puestos()
    {
        return $this->hasMany(Puesto::class, 'id_departamento');
    }
}