<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $table = 'application';
protected $fillable = [
    'internship_id',
    'user_id',
    'name',
    'email',
    'cv',
    'status',
];


  public function internship()
    {
        return $this->belongsTo(Internship::class, 'internship_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }


}
