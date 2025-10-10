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

    \DB::table('agendas')->insert(array(
      0 =>
        array(
          'id' => 1,
          'uuid' => '2ccde2b8-040c-4a7a-a193-2e08645b1ef7',
          'title' => 'Mapaba',
          'cabang' => 'PMII Cabang Kota Bandung',
          'komisariat_id' => NULL,
          'rayon_id' => NULL,
          'kategori_agenda_id' => NULL,
          'dateTime' => NULL,
          'tempat' => NULL,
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
      1 =>
        array(
          'id' => 2,
          'uuid' => '56a7628c-d124-4630-96b8-969cbd257e10',
          'title' => 'aaa',
          'cabang' => 'PMII Cabang Kota Bandung',
          'komisariat_id' => NULL,
          'rayon_id' => NULL,
          'kategori_agenda_id' => NULL,
          'dateTime' => NULL,
          'tempat' => NULL,
          'status_terlaksana' => 'Belum Terlaksana',
          'jumlah_peserta' => NULL,
          'evaluasi' => NULL,
          'created_by' => 'rifqi',
          'updated_by' => 'unknown',
          'deleted_by' => NULL,
          'deleted_at' => NULL,
          'created_at' => '2025-10-09 20:28:13',
          'updated_at' => '2025-10-09 20:28:13',
        ),
      2 =>
        array(
          'id' => 3,
          'uuid' => 'b77275e0-10d2-448d-a0e1-0766f7cdbb91',
          'title' => 'sss',
          'cabang' => 'PMII Cabang Kota Bandung',
          'komisariat_id' => NULL,
          'rayon_id' => NULL,
          'kategori_agenda_id' => NULL,
          'dateTime' => NULL,
          'tempat' => NULL,
          'status_terlaksana' => 'Belum Terlaksana',
          'jumlah_peserta' => NULL,
          'evaluasi' => NULL,
          'created_by' => 'rifqi',
          'updated_by' => 'unknown',
          'deleted_by' => NULL,
          'deleted_at' => NULL,
          'created_at' => '2025-10-09 20:33:01',
          'updated_at' => '2025-10-09 20:33:01',
        ),
      3 =>
        array(
          'id' => 4,
          'uuid' => '732b7e6f-5d84-410c-bd65-11bd3dc0fff9',
          'title' => 'fff',
          'cabang' => 'PMII Cabang Kota Bandung',
          'komisariat_id' => NULL,
          'rayon_id' => NULL,
          'kategori_agenda_id' => NULL,
          'dateTime' => NULL,
          'tempat' => NULL,
          'status_terlaksana' => 'Belum Terlaksana',
          'jumlah_peserta' => NULL,
          'evaluasi' => NULL,
          'created_by' => 'rifqi',
          'updated_by' => 'rifqi',
          'deleted_by' => NULL,
          'deleted_at' => NULL,
          'created_at' => '2025-10-09 20:33:38',
          'updated_at' => '2025-10-09 20:34:05',
        ),
    ));


  }
}
