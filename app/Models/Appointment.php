<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\SoftDeletes;

class Appointment extends Model
{
    use HasUlids, SoftDeletes;
    protected $fillable = ['doctor_id','patient_id','scheduled_at','duration_min','status','reason','notes'];
    

    protected $casts = ['scheduled_at'=>'datetime'];

    public function doctor(){ return $this->belongsTo(Doctor::class); }
    public function patient(){ return $this->belongsTo(Patient::class); }
}

