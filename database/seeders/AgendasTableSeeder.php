<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AgendasTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('agendas')->delete();
        
        \DB::table('agendas')->insert(array (
            0 => 
            array (
                'id' => 1,
                'uuid' => '2ccde2b8-040c-4a7a-a193-2e08645b1ef7',
                'title' => 'Mapaba',
                'cabang' => 'PMII Cabang Kota Bandung',
                'komisariat_id' => NULL,
                'rayon_id' => NULL,
                'kategori_agenda_id' => NULL,
                'dateTime' => NULL,
                'lokasi' => NULL,
                'status_terlaksana' => 'Belum Terlaksana',
                'jumlah_peserta' => NULL,
                'evaluasi' => NULL,
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 20:36:38',
                'updated_at' => '2025-10-06 20:36:38',
            ),
        ));
        
        
    }
}