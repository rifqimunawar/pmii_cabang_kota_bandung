<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class KategoriEbooksTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('kategori_ebooks')->delete();
        
        \DB::table('kategori_ebooks')->insert(array (
            0 => 
            array (
                'id' => 1,
                'uuid' => 'c784a146-f044-4059-8cf0-8b088c1b53d1',
                'name' => 'Keagamaan',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-10 16:57:24',
                'updated_at' => '2025-10-10 16:57:24',
            ),
            1 => 
            array (
                'id' => 2,
                'uuid' => 'b33612a4-ff3b-40e6-bf78-bc68b3e90548',
                'name' => 'Teknik',
                'created_by' => 'rifqi',
                'updated_by' => 'unknown',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-10-10 16:57:36',
                'updated_at' => '2025-10-10 16:57:36',
            ),
        ));
        
        
    }
}