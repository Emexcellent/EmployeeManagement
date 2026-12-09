<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Nivel extends Model
{
    protected $table = 'niveles';
    protected $primaryKey = 'IDnivel';
    protected $fillable = ['salario'];

     public $timestamps = false;

    public function empleados(){
        return $this->hasMany(Empleado::class, 'IDnivel');
    }
}
