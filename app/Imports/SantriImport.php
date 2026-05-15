<?php

namespace App\Imports;

use App\Models\Santri;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SantriImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        return new Santri([
            'namaLengkap'   => $row['namalengkap'],
            'kelas'         => $row['kelas'],
            'angkatan'      => $row['angkatan'],
            'nis'           => $row['nis'],
            'jenisKelamin'  => $row['jeniskelamin'],
            'tempatLahir'   => $row['tempatlahir'],
            'tanggalLahir'  => $row['tanggallahir'],
            'alamat'        => $row['alamat'],
            'statusSantri'  => $row['statussantri'],
            'tahunMasuk'    => $row['tahunmasuk'],
        ]);
    }
}
