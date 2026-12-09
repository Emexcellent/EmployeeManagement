<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cargo extends Model
{
    protected $table = 'cargos';
    protected $primaryKey = 'IDcargo';
    protected $fillable = ['nombre_cargo'];
    public $timestamps = false;
    public function empleados()
    {
        return $this->hasMany(Empleado::class, 'IDcargo');
    }
}
