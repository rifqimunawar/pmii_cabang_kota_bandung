<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class TahunsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('tahuns')->delete();
        
        \DB::table('tahuns')->insert(array (
            0 => 
            array (
                'id' => 1,
                'uuid' => 'cd8365d0-9a39-46ca-8f10-19d9f255e51d',
                'tahun' => 2019,
                'created_by' => 'rifqi',
                'updated_by' => 'rifqi',
                'deleted_by' => 'rifqi',
                'deleted_at' => '2025-10-06 22:18:13',
                'created_at' => '2025-10-06 21:58:48',
                'updated_at' => '2025-10-06 22:18:13',
            ),
            1 => 
            array (
                'id' => 2,
                'uuid' => '3afd3f37-3f66-43d6-9394-268537b56d09',
                'tahun' => 2020,
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 21:59:07',
                'updated_at' => '2025-10-06 21:59:07',
            ),
            2 => 
            array (
                'id' => 3,
                'uuid' => 'eb7a5439-3c7f-47ec-8543-296912cd8fff',
                'tahun' => 2021,
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 21:59:17',
                'updated_at' => '2025-10-06 21:59:17',
            ),
            3 => 
            array (
                'id' => 4,
                'uuid' => '883da880-4f41-4f4e-af08-8471ec2632d0',
                'tahun' => 2022,
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 21:59:24',
                'updated_at' => '2025-10-06 21:59:24',
            ),
            4 => 
            array (
                'id' => 5,
                'uuid' => '7f7c7eb6-4ee1-4533-a07c-387cfac8a587',
                'tahun' => 2023,
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 21:59:32',
                'updated_at' => '2025-10-06 21:59:32',
            ),
            5 => 
            array (
                'id' => 6,
                'uuid' => 'dd7b3645-aee4-433b-b4bf-419c667de95b',
                'tahun' => 2024,
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 21:59:40',
                'updated_at' => '2025-10-06 21:59:40',
            ),
            6 => 
            array (
                'id' => 7,
                'uuid' => 'd31ceb2b-71a4-44f6-a99a-d37e528cfc0b',
                'tahun' => 2025,
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 21:59:46',
                'updated_at' => '2025-10-06 21:59:46',
            ),
        ));
        
        
    }
}