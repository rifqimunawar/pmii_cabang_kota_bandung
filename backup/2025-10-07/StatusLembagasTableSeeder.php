<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class StatusLembagasTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('status_lembagas')->delete();
        
        \DB::table('status_lembagas')->insert(array (
            0 => 
            array (
                'id' => 1,
                'uuid' => '33b0fc9b-60f4-4b7f-8a89-cd29c729008f',
                'status' => 'Definitif',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:02:23',
                'updated_at' => '2025-10-07 09:02:23',
            ),
            1 => 
            array (
                'id' => 2,
                'uuid' => '1beae589-a641-48e5-ae0a-74f6a3279370',
                'status' => 'Persiapan',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:02:38',
                'updated_at' => '2025-10-07 09:02:38',
            ),
            2 => 
            array (
                'id' => 3,
                'uuid' => '6886aa9c-7581-4e87-b878-bd10e13a6435',
                'status' => 'Penggagas',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-07 09:02:47',
                'updated_at' => '2025-10-07 09:02:47',
            ),
        ));
        
        
    }
}