<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    //
    protected $primaryKey = 'rid';

    protected $fillable = [
        'name',
        'description',
        'type',
        'Cookingtime',
        'ingredients',
        'instructions',
        'image',
        'uid'
    ];

    public function user(){
        return $this->belongsTo(User::class, 'uid');
    }
}
