<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RekeningsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('rekenings')->delete();
        
        \DB::table('rekenings')->insert(array (
            0 => 
            array (
                'id' => 1,
                'uuid' => 'df493845-8d1c-407a-ba9b-ab14869490ec',
                'rekening' => 'Cash',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-07-27 11:05:58',
                'updated_at' => '2025-07-27 11:05:58',
            ),
            1 => 
            array (
                'id' => 2,
                'uuid' => '3453a5fc-ff3f-41e4-917e-88ac77ab9215',
                'rekening' => 'BRI Update',
                'created_by' => 'rifqi',
                'updated_by' => 'rifqi',
                'deleted_by' => 'rifqi',
                'deleted_at' => '2025-07-27 11:06:30',
                'created_at' => '2025-07-27 11:06:15',
                'updated_at' => '2025-07-27 11:06:30',
            ),
        ));
        
        
    }
}