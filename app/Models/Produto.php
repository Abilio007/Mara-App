<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Produto extends Model
{
    protected $fillable = ['nome', 'categoria', 'detalhes', 'preco', 'user_id', 'like_count', 'pic_name'];
    
    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
