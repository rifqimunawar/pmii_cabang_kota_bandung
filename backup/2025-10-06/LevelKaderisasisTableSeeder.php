<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class LevelKaderisasisTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('level_kaderisasis')->delete();
        
        \DB::table('level_kaderisasis')->insert(array (
            0 => 
            array (
                'id' => 1,
                'uuid' => '31618bf7-c090-4cfa-a3b8-2095cda86627',
                'level_kaderisasi' => 'Pra Mapaba Update',
                'created_by' => 'rifqi',
                'updated_by' => 'rifqi',
                'deleted_by' => 'rifqi',
                'deleted_at' => '2025-10-05 18:59:09',
                'created_at' => '2025-10-05 18:55:14',
                'updated_at' => '2025-10-05 18:59:09',
            ),
            1 => 
            array (
                'id' => 2,
                'uuid' => 'a6189824-02d5-439f-8f32-f4f2b4725a3c',
                'level_kaderisasi' => 'Pra Mapaba',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:58:17',
                'updated_at' => '2025-10-05 18:58:17',
            ),
            2 => 
            array (
                'id' => 3,
                'uuid' => 'c333feb5-f8e2-465a-ada2-6957151fc560',
                'level_kaderisasi' => 'Mapaba',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:59:20',
                'updated_at' => '2025-10-05 18:59:20',
            ),
            3 => 
            array (
                'id' => 4,
                'uuid' => '9998e347-9d40-4f64-96bb-48dbb5e06e5a',
                'level_kaderisasi' => 'PKD',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:59:28',
                'updated_at' => '2025-10-05 18:59:28',
            ),
            4 => 
            array (
                'id' => 5,
                'uuid' => 'ee8f584c-8de9-445c-97cf-3dec234b73d7',
                'level_kaderisasi' => 'PKL',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:59:36',
                'updated_at' => '2025-10-05 18:59:36',
            ),
            5 => 
            array (
                'id' => 6,
                'uuid' => 'd163bb8f-8938-463f-83a0-757281cf5f71',
                'level_kaderisasi' => 'PKN',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 18:59:43',
                'updated_at' => '2025-10-05 18:59:43',
            ),
        ));
        
        
    }
}