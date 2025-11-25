<?php

namespace App\Exports;

use App\Models\Cinema;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CinemaExport implements FromCollection, WithHeadings, WithMapping
{
    //membuat property untuk no urutan data
    private $key = 0;

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        //memanggil data yg bakal di munculin di excel
        return Cinema::all();
    }

    //menentukan header data (th)
    public function headings(): array
    {
        return [
            'No','Nama Bioskop','Lokasi',
        ];
    }

    //menetukan isi data (td)
    public function map($cinema): array
    {
        return [
            //menambahkan sebanyak 1 setiap data dari $key = 0 diatas
            ++$this->key,
            $cinema->name,
            $cinema->location,
        ];
    }
}
