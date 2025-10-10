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
                'jk' => NULL,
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
            1 => 
            array (
                'id' => 10,
                'uuid' => '05d4278c-8375-4b82-a71f-2acfd98992d0',
                'fullname' => 'Kiara Tolol',
                'komisariat_id' => 1,
                'rayon_id' => 1,
                'user_id' => 10,
                'level_kaderisasi_id' => 5,
                'nim_nik' => '624321111111',
                'jk' => 'P',
                'tempat_lahir' => 'Ea ratione fugit qu',
                'tgl_lahir' => '1998-03-15',
                'alamat' => 'Praesentium exercita',
                'sma' => 'Voluptatem maxime su',
                'thn_lulus_sma' => '5521',
                'thn_masuk' => '2024',
                'thn_mapaba' => '2021',
                'thn_pkd' => NULL,
                'thn_pkl' => NULL,
                'thn_pkn' => NULL,
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:02:06',
                'updated_at' => '2025-10-07 10:02:06',
            ),
            2 => 
            array (
                'id' => 11,
                'uuid' => '34ee9a35-2ed1-45f5-b9ae-753a09b42d60',
                'fullname' => 'Kiara Tolol',
                'komisariat_id' => 1,
                'rayon_id' => 1,
                'user_id' => 10,
                'level_kaderisasi_id' => 5,
                'nim_nik' => '624321111111',
                'jk' => 'P',
                'tempat_lahir' => 'Ea ratione fugit qu',
                'tgl_lahir' => '1998-03-15',
                'alamat' => 'Praesentium exercita',
                'sma' => 'Voluptatem maxime su',
                'thn_lulus_sma' => '5521',
                'thn_masuk' => '2024',
                'thn_mapaba' => '2021',
                'thn_pkd' => NULL,
                'thn_pkl' => NULL,
                'thn_pkn' => NULL,
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:02:06',
                'updated_at' => '2025-10-07 10:02:06',
            ),
            3 => 
            array (
                'id' => 12,
                'uuid' => '9783c26a-747f-46e5-8401-e3cee929b14b',
                'fullname' => 'Bryar Singleton',
                'komisariat_id' => 1,
                'rayon_id' => 1,
                'user_id' => 11,
                'level_kaderisasi_id' => 4,
                'nim_nik' => '534333333333',
                'jk' => 'L',
                'tempat_lahir' => 'Sit vero labore quas',
                'tgl_lahir' => '1977-07-15',
                'alamat' => 'Est corrupti omnis',
                'sma' => 'Nisi quia aut amet',
                'thn_lulus_sma' => '1921',
                'thn_masuk' => '2022',
                'thn_mapaba' => '2022',
                'thn_pkd' => NULL,
                'thn_pkl' => NULL,
                'thn_pkn' => NULL,
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:02:57',
                'updated_at' => '2025-10-07 10:02:57',
            ),
            4 => 
            array (
                'id' => 13,
                'uuid' => '6ef3b0f5-19e0-4b88-910d-1775effb9b58',
                'fullname' => 'loura',
                'komisariat_id' => 1,
                'rayon_id' => 2,
                'user_id' => 12,
                'level_kaderisasi_id' => 5,
                'nim_nik' => '1111111111',
                'jk' => 'L',
                'tempat_lahir' => 'Magna suscipit aut n',
                'tgl_lahir' => '2012-04-19',
                'alamat' => 'Accusamus non labore',
                'sma' => 'Natus dolores et omn',
                'thn_lulus_sma' => '6221',
                'thn_masuk' => '2024',
                'thn_mapaba' => '2022',
                'thn_pkd' => NULL,
                'thn_pkl' => NULL,
                'thn_pkn' => NULL,
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:05:03',
                'updated_at' => '2025-10-07 10:05:03',
            ),
            5 => 
            array (
                'id' => 14,
                'uuid' => '687a07e6-55bb-4dea-b190-2a8bab22e3cf',
                'fullname' => 'lira',
                'komisariat_id' => 1,
                'rayon_id' => 1,
                'user_id' => 13,
                'level_kaderisasi_id' => 3,
                'nim_nik' => '11111111111',
                'jk' => 'L',
                'tempat_lahir' => 'Nemo tempore culpa',
                'tgl_lahir' => '2018-07-16',
                'alamat' => 'Reiciendis est ex ex',
                'sma' => 'Dolorum qui pariatur',
                'thn_lulus_sma' => '3611',
                'thn_masuk' => '2025',
                'thn_mapaba' => '2025',
                'thn_pkd' => NULL,
                'thn_pkl' => NULL,
                'thn_pkn' => NULL,
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 10:05:28',
                'updated_at' => '2025-10-07 10:05:28',
            ),
        ));
        
        
    }
}