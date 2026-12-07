<?php

namespace Database\Seeders;

use App\Models\Warga;
use Illuminate\Database\Seeder;

class WargaSeeder extends Seeder
{
    public function run(): void
    {
        $dataWarga = [
            ['nama' => 'Kasmanto',             'nik' => '3520031709780003', 'hp' => '081359482716', 'rt' => '04'],
            ['nama' => 'Rendi Dimas Julianto', 'nik' => '3520032407020002', 'hp' => '085736194820', 'rt' => '04'],
            ['nama' => 'Hastutik',             'nik' => '3520035205810001', 'hp' => '082143859204', 'rt' => '04'],
            ['nama' => 'Sutrisno',             'nik' => '3520030903720004', 'hp' => '081234918275', 'rt' => '04'],
            ['nama' => 'Dimas Alip',           'nik' => '3520031502050001', 'hp' => '085852719364', 'rt' => '04'],
            ['nama' => 'Parno',                'nik' => '3520032811740002', 'hp' => '082231648952', 'rt' => '04'],
            ['nama' => 'Anang Mulail',         'nik' => '3520030608010003', 'hp' => '081332750491', 'rt' => '04'],
            ['nama' => 'Sulasmiati',           'nik' => '3520036310760002', 'hp' => '085230948173', 'rt' => '04'],
            ['nama' => 'Putut Pras',           'nik' => '3520031401830001', 'hp' => '081259037468', 'rt' => '04'],
            ['nama' => 'Bayu Satria',          'nik' => '3520031910060002', 'hp' => '085748201935', 'rt' => '04'],
            ['nama' => 'Sugito',               'nik' => '3520030406700001', 'hp' => '082139475618', 'rt' => '04'],
            ['nama' => 'Hariyono',             'nik' => '3520032504790003', 'hp' => '081357294083', 'rt' => '04'],
            ['nama' => 'Abimanyu',             'nik' => '3520031112030001', 'hp' => '085649182730', 'rt' => '04'],
            ['nama' => 'Mali',                 'nik' => '3520032107710002', 'hp' => '082334817269', 'rt' => '04'],
            ['nama' => 'Ernawati',             'nik' => '3520034802850001', 'hp' => '081246829517', 'rt' => '04'],
            ['nama' => 'Bambang Kurniawan',    'nik' => '3520032703000002', 'hp' => '085258173946', 'rt' => '04'],
            ['nama' => 'Siswanto',             'nik' => '3520031212750004', 'hp' => '081336928405', 'rt' => '04'],
            ['nama' => 'Indra Wijaya',         'nik' => '3520030805070001', 'hp' => '085843920617', 'rt' => '04'],
            ['nama' => 'Kuslan',               'nik' => '3520031908730001', 'hp' => '082245019384', 'rt' => '04'],
            ['nama' => 'Aditya Rendi',         'nik' => '3520032209040003', 'hp' => '081238504729', 'rt' => '04'],
            ['nama' => 'Pendi',                'nik' => '3520030510820002', 'hp' => '085731049286', 'rt' => '04'],
        ];

        foreach ($dataWarga as $d) {
            Warga::updateOrCreate(
                ['nik' => $d['nik']],
                [
                    'nama_lengkap' => $d['nama'],
                    'no_hp'        => $d['hp'],
                    'no_rt'        => $d['rt'],
                    'alamat'       => 'Kel. Dukuh, Kec. Lembeyan',
                    'status'       => 'aktif',
                ]
            );
        }
    }
}
