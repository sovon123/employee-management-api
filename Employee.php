<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $table = 'employees';
    protected $fillable = [

        'employee_id',

        'first_name',

        'last_name',

        'email',

        'phone',

        'department',

        'designation',

        'joining_date',

        'salary',

        'status'
    ];

    public function leaves()
    {
        return $this->hasMany(Leave::class);
    }
}