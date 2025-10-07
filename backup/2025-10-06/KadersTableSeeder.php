<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class KadersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('kaders')->delete();
        
        \DB::table('kaders')->insert(array (
            0 => 
            array (
                'id' => 1,
                'uuid' => '049ad5fb-99d3-4949-9858-49f4525b9e9a',
                'fullname' => 'Rifqi Munawar Ridwan',
                'komisariat_id' => NULL,
                'rayon_id' => NULL,
                'user_id' => NULL,
                'level_kaderisasi_id' => NULL,
                'nim_nik' => NULL,
                'tempat_lahir' => NULL,
                'tgl_lahir' => NULL,
                'alamat' => NULL,
                'sma' => NULL,
                'thn_lulus_sma' => NULL,
                'thn_masuk' => NULL,
                'thn_mapaba' => NULL,
                'thn_pkd' => NULL,
                'thn_pkl' => NULL,
                'thn_pkn' => NULL,
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 20:24:35',
                'updated_at' => '2025-10-06 20:24:35',
            ),
        ));
        
        
    }
}