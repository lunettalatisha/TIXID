<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Cinema extends Model
{
    // mendaftarkan SoftDeletes
    use SoftDeletes;
    protected $fillable = ['name', 'location']; // mendaftarkan kolom agar data2 tsb bisa diisi

    // mendefinisikan relasi, karna ke schedule nya itu many jadi jamak (s)
    public function schedules()
    {
        //hasMany()= one to many
        //hasOne()= one to one
        return $this->hasMany(Schedule::class);
    }

}
