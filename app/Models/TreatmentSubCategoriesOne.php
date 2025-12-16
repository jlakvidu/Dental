<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TreatmentSubCategoriesOne extends Model
{
    use HasFactory;
    protected $fillable = [
        'treatment_id',
        'name',
        'description',
        'showDropDown'
    ];

    public function treatment()
    {
        return $this->belongsTo(Treatment::class);
    }
}
