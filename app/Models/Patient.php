<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use SoftDeletes;

    // 1) Bloquea 'id' en asignación masiva
    protected $guarded = ['id'];

    // 2) (Defensivo) Si llega 'id' en el create, lo anulamos para que MySQL autoincremente
    protected static function booted()
    {
        static::creating(function ($model) {
            $model->id = null;
        });
    }

    protected $fillable = [
        'first_name','last_name','dob','sex','email','phone','curp','address',
    ];

    public function appointments(){ return $this->hasMany(\App\Models\Appointment::class); }

    public function getFullNameAttribute(){
        return trim("{$this->first_name} {$this->last_name}");
    }
}
