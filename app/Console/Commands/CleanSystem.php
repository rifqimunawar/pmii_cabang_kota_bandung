<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class CleanSystem extends Command
{
  protected $signature = 'clean:system';
  protected $description = 'Membersihkan cache, view, log, dan session Laravel';

  public function handle()
  {
    $this->info('Membersihkan cache dan file sementara...');

    Artisan::call('cache:clear');
    Artisan::call('view:clear');
    Artisan::call('config:clear');
    Artisan::call('route:clear');
    Artisan::call('optimize:clear');

    $this->clearDir(storage_path('framework/sessions'));
    $this->clearDir(storage_path('logs'));

    $this->info('✅ Semua cache, view, log, dan session berhasil dibersihkan.');
    return Command::SUCCESS;
  }

  private function clearDir($path)
  {
    if (!is_dir($path)) {
      return;
    }

    foreach (glob("$path/*") as $file) {
      if (is_file($file)) {
        @unlink($file);
      } elseif (is_dir($file)) {
        $this->clearDir($file);
        @rmdir($file);
      }
    }
  }
}
