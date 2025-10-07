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
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 22:06:12',
                'updated_at' => '2025-10-05 22:06:12',
            ),
        ));
        
        
    }
}