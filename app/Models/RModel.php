<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class RModel extends Model
{
   use HasFactory;

   protected $primaryKey = "id";
   public $timestamps = true; //created_at e updated_at
   public $incrementing = true; //valor autoincremental pra key
   protected $fillable = [];

   public function beforeSave(){
     return true;
   }

   public function save(array $options = []){
    try{
        if(!$this->beforeSave()){
            return false;
        }
        return parent::save($options); ## vai chamar o metodo save da classe pai (mmodel)
    }catch(\Exception $e){
        throw new \Exception($e->getMessage());
    }
   }
}
