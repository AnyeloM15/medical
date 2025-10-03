<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\SoftDeletes;
class Doctor extends Model
{
    use HasUlids, SoftDeletes;
    protected $fillable = ['user_id','license_number','specialty','phone','notes'];
    // Neutraliza cualquier boot/observer que intente poner ULID en id
    protected static function booted()
    {
        static::creating(function ($model) {
            // si trae algo en id (ej. ULID), lo limpiamos para que MySQL auto-numere
            $model->id = null;
        });
    }

    public function user(){ return $this->belongsTo(User::class); }
    public function appointments(){ return $this->hasMany(Appointment::class); }
}
