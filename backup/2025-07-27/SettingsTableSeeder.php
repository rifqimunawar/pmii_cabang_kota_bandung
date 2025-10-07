<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SettingsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('settings')->delete();
        
        \DB::table('settings')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'ARMANIYYAH',
                'alamat' => 'Bekasi',
                'email' => 'armaniyyah@gmail.com',
                'phone' => '085161145097',
                'base_url' => 'http://127.0.0.1:8000/',
                'logo' => 'logo_20250727044610.png',
                'background' => 'background_20250726160307.jpg',
                'description' => NULL,
                'social_facebook' => NULL,
                'social_twitter' => NULL,
                'social_instagram' => NULL,
                'created_by' => 'unknown',
                'updated_by' => 'rifqimunawar',
                'deleted_by' => NULL,
                'deleted_at' => NULL,
                'created_at' => NULL,
                'updated_at' => '2025-07-27 04:56:01',
            ),
        ));
        
        
    }
}