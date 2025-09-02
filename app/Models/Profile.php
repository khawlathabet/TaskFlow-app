<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Profile extends Model
{
    use HasFactory;
    protected $guarded=['id'];//tout le input sont accesible sauf que "id"
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
