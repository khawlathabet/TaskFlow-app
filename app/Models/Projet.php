<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Projet extends Model
{
    protected $fillable=['title','description','status'];
    protected $table = 'projets';
    public function tasks()
    {
        return $this->belongsToMany(Task::class,'projet_task');
    }
}
