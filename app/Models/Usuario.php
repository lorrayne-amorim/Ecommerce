<?php

namespace App\Models;
use Illuminate\Auth\Authenticatable as AuthenticatableTrait;
use Illuminate\Contracts\Auth\Authenticatable;

class Usuario extends RModel implements Authenticatable
{
    use AuthenticatableTrait;

    protected $table = 'usuarios';

    protected $fillable = ['email','login','password','nome'];

    public function setLoginAttribute($login){
        $value = preg_replace("/[^0-9]/", "", $login);
        $this->attributes["login"] = $value;
    }
}
