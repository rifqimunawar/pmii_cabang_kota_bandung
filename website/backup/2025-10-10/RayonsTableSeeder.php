<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RayonsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('rayons')->delete();
        
        \DB::table('rayons')->insert(array (
            0 => 
            array (
                'id' => 1,
                'uuid' => '2febfd28-e00c-4c73-bc8c-dbf469579d81',
                'nama_rayon' => 'Teknik',
                'komisariat_id' => 1,
                'fakultas' => 'Teknik',
                'status_lembaga_id' => 1,
                'created_by' => 'rifqi',
                'updated_by' => 'rifqi',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 22:06:12',
                'updated_at' => '2025-10-07 09:16:23',
            ),
            1 => 
            array (
                'id' => 2,
                'uuid' => '7a80475f-fc56-4d48-a58b-65297237a7bf',
                'nama_rayon' => 'Fikom',
                'komisariat_id' => 1,
                'fakultas' => 'Ilmu Komunikasi',
                'status_lembaga_id' => 1,
                'created_by' => 'rifqi',
                'updated_by' => 'rifqi',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 08:30:38',
                'updated_at' => '2025-10-07 09:16:30',
            ),
            2 => 
            array (
                'id' => 3,
                'uuid' => '95d5230f-6959-4c40-ab85-603cf024ea1e',
                'nama_rayon' => 'Teknik',
                'komisariat_id' => 3,
                'fakultas' => 'Ilmu Komunikasi',
                'status_lembaga_id' => 1,
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-08 06:59:52',
                'updated_at' => '2025-10-08 06:59:52',
            ),
        ));
        
        
    }
}