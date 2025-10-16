<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;

class Clientes extends Model
{
    //
    use HasFactory;//es un trait en Laravel que vincula un modelo Eloquent a su fábrica de modelos correspondiente, lo que permite instanciar y crear datos de prueba para ese modelo de forma automática y sencilla
    protected $table='clientes';//nombre de la tabla en la base de datos
    protected $fillable=['nombre','apellido','direccion','email','telefono'];//atributos que se pueden asignar de manera masiva
}
