<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Produto;

class Produto extends Model
{
    //Colocamos o que é necessário no BD
    protected $fillable =[
        'nome', 'marca', 'estoque'
    ];

    public function produtos(){
        return $this->hasMany(Movimento::class);
    } //relacionamento um para muitos 
}
