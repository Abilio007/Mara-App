<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Venda;

class Encomenda extends Model
{
    protected $fillable = ['user_id', 'venda_id', 'latitude', 'longitude', 'detalhes_local', 'estado'];
    
    
    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
    
    public function venda(){
        return $this->belongsTo(Venda::class, 'venda_id');
    }
}
