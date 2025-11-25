<?php

namespace App\Exports;

use App\Models\Promo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PromoExport implements FromCollection, WithHeadings, WithMapping
{
    //membuat property untuk no urutan data
    private $key = 0;

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        //memanggil data yg bakal di munculin di excel
        return Promo::all();
    }

    //menentukan header data (th)
    public function headings(): array
    {
        return [
            'No','Kode Promo','Total Potongan',
        ];
    }

    //menetukan isi data (td)
    public function map($promo): array
    {
        return [
            //menambahkan sebanyak 1 setiap data dari $key = 0 diatas
            ++$this->key,
            $promo->promo_code,
            $promo->type === 'percent' ? $promo->discount . '%' : 'Rp ' . number_format($promo->discount, 0, ',', '.'),
        ];
    }

}
