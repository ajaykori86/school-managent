<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeStructure extends Model
{
    protected $fillable = [
        'class_id',
        'fee_type',
        'amount',
        'academic_year',
        'due_date',
    ];

    public function class()
    {
        return $this->belongsTo(Grade::class, 'class_id');
    }

    public function payments()
    {
        return $this->hasMany(FeePayment::class);
    }
}
