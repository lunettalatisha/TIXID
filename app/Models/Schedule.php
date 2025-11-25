<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Schedule extends Model
{
    //
    use SoftDeletes;

    protected $fillable = ['cinema_id', 'movie_id', 'hours', 'price'];

    // array : [],json : {}/ "[]"
    // di migration support json,biar isi data jsonnya menggunakan format array,tambahkan:

    protected function casts(): array
    {
        return [
            'hours' => 'array', //mengubah data hours ke array
        ];
    }

    // karna cinema posisi one,jadi tunggal
public function cinema()
    {
        return $this->belongsTo(Cinema::class);
    }

    // karna movie posisi one,jadi tunggal
    public function movie()
    {
        return $this->belongsTo(Movie::class);
    }

    public function tickets() {
        return $this->hasMany(Ticket::class);
    }
}
