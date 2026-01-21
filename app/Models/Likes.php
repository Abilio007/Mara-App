<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Produto;

class Likes extends Model
{
    protected $fillable = ['user_id', 'produto_id'];

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function produto(){
        return $this->belongsTo(Produto::class, 'produto_id');
    }

}
