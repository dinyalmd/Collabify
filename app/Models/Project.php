<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'user_id',
        'title', 
        'description',
        'disciplines_needed',
        'status'
    ];
    public function user(){
        return $this->belongsTo(User::class);
    }
    public function application(){
        return $this->hasMany(Application::class);
    }
}
