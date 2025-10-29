<?php
namespace Database\Seeders;

use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TemplateCrudsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        // Hapus data lama
        DB::table('template_cruds')->delete();

        $faker = Faker::create('id_ID'); // Bahasa Indonesia (opsional)
        $data  = [];

        // Jumlah sample data yang ingin dibuat
        $jumlahData = 2980;

        for ($i = 1; $i <= $jumlahData; $i++) {
            $deleted = $faker->boolean(10); // 10% kemungkinan data terhapus

            $data[] = [
                'id'         => $i,
                'uuid'       => (string) Str::uuid(),
                'title'      => ucfirst($faker->words(rand(5, 20), true)),
                'created_by' => $faker->randomElement(['rifqi', 'admin', 'system', 'guest']),
                'updated_by' => $faker->randomElement(['rifqi', 'system', 'editor', 'unknown']),
                'deleted_by' => $deleted ? $faker->randomElement(['rifqi', 'system', 'admin']) : null,
                'deleted_at' => $deleted ? $faker->dateTimeThisYear() : null,
                'created_at' => $faker->dateTimeThisYear(),
                'updated_at' => $faker->dateTimeThisYear(),
            ];
        }

        DB::table('template_cruds')->insert($data);
    }
}
