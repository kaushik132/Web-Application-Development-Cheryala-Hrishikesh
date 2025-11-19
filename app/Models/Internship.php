<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Internship extends Model
{
    protected $table = 'internship';
    protected $fillable = [
    'company_name',
    'position_title',
    'location',
    'duration',
    'stipend',
    'description',
    'requirements',
    'category',
    'apply_by',
];



    public function applications()
    {
        return $this->hasMany(Application::class, 'internship_id');
    }

}
