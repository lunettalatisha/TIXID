<?php

namespace App\Exports;

use App\Models\Schedule;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;



class ScheduleExport implements FromCollection, WithHeadings, WithMapping
{
    //membuat property untuk no urutan data
    private $key = 0;

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        //memanggil data yg bakal di munculin di excel
        return Schedule::all();
    }

    //menentukan header data (th)
    public function headings(): array
    {
        return [
            'No','Nama Bioskop','Judul Film','Jam Tayang','Harga',
        ];
    }

    //menetukan isi data (td)
    public function map($schedule): array
    {
        return [
            //menambahkan sebanyak 1 setiap data dari $key = 0 diatas
            ++$this->key,
            $schedule['cinema']['name'],
            $schedule['movie']['title'],
            implode(',', json_decode($schedule->hours, true)),
            'Rp ' . number_format($schedule->price, 0, ',', '.'),
        ];
    }
}
