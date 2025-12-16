<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'otherNote',
        'visitDate',
        'totalAmount',
        'advanceAmount',
    ];

    protected $casts = [
        'visitDate' => 'datetime', // Ensure visitDate is cast to a Carbon instance
    ];

    public function invoiceTreatment()
    {
        return $this->hasMany(InvoiceTreatment::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
