<?php
namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //   'username' => 'Test',
        //   'email' => 'test@example.com',
        // ]);
        $this->call(UsersTableSeeder::class);
        $this->call(MenusTableSeeder::class);
        $this->call(LogActvitiesTableSeeder::class);
        $this->call(SettingsTableSeeder::class);
        $this->call(RolesTableSeeder::class);
        $this->call(RoleAksesMenusTableSeeder::class);

        $this->call(LevelKaderisasisTableSeeder::class);
        $this->call(KomisariatsTableSeeder::class);
        $this->call(RayonsTableSeeder::class);
        $this->call(KategoriAgendasTableSeeder::class);
        $this->call(KadersTableSeeder::class);
        $this->call(AgendasTableSeeder::class);
        $this->call(TahunsTableSeeder::class);
        $this->call(StatusLembagasTableSeeder::class);
        $this->call(KategoriArtikelsTableSeeder::class);
        $this->call(KategoriEbooksTableSeeder::class);
        $this->call(ArtikelsTableSeeder::class);
        $this->call(EbooksTableSeeder::class);
        $this->call(GalerisTableSeeder::class);
        $this->call(TemplateCrudsTableSeeder::class);
    }
}
