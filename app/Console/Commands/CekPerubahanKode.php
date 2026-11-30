<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

class CekPerubahanKode extends Command
{
    protected $signature = 'app:cek-perubahan {--simpan-baseline : Simpan sidik jari SHA-256 kode saat ini sebagai acuan resmi}';

    protected $description = 'Deteksi setiap file kode yang diubah, ditambah, atau dihapus menggunakan SHA-256 dan riwayat Git';

    private array $watchedDirs = [
        'app',
        'routes',
        'config',
        'bootstrap',
        'database/migrations',
        'database/seeders',
        'resources/views',
    ];

    public function handle(): int
    {
        $baselinePath = storage_path('app/code-integrity.json');
        $currentHashes = $this->collectHashes();

        if ($this->option('simpan-baseline') || ! file_exists($baselinePath)) {
            $payload = [
                'dibuat_pada' => now()->format('Y-m-d H:i:s'),
                'total_file' => count($currentHashes),
                'files' => $currentHashes,
            ];
            file_put_contents($baselinePath, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

            $this->info('Baseline integritas kode berhasil disimpan ('.count($currentHashes).' file dipantau).');
            $this->line("Lokasi baseline: {$baselinePath}");

            return self::SUCCESS;
        }

        $baseline = json_decode(file_get_contents($baselinePath), true);
        $oldHashes = $baseline['files'] ?? [];

        $modified = [];
        $added = [];
        $deleted = [];

        foreach ($currentHashes as $file => $hash) {
            if (! array_key_exists($file, $oldHashes)) {
                $added[] = $file;
            } elseif ($oldHashes[$file] !== $hash) {
                $modified[] = $file;
            }
        }

        foreach ($oldHashes as $file => $hash) {
            if (! array_key_exists($file, $currentHashes)) {
                $deleted[] = $file;
            }
        }

        $this->line('Baseline dibuat pada: '.($baseline['dibuat_pada'] ?? '-'));
        $this->newLine();

        if (empty($modified) && empty($added) && empty($deleted)) {
            $this->info('AMAN: Tidak ada file kode yang berubah sejak baseline terakhir.');
        } else {
            $this->warn('TERDETEKSI PERUBAHAN KODE:');

            foreach ($modified as $file) {
                $this->error("  [DIUBAH]   {$file}");
            }
            foreach ($added as $file) {
                $this->warn("  [DITAMBAH] {$file}");
            }
            foreach ($deleted as $file) {
                $this->error("  [DIHAPUS]  {$file}");
            }
        }

        $this->newLine();
        $this->line('--- Status Git Saat Ini ---');
        $gitStatus = trim((string) shell_exec('git status --short 2>&1'));
        $this->line($gitStatus !== '' ? $gitStatus : 'Working tree bersih.');

        $this->newLine();
        $this->line('--- 5 Commit Terakhir ---');
        $gitLog = trim((string) shell_exec('git log -n 5 --pretty=format:"%h | %an | %ad | %s" --date=short 2>&1'));
        $this->line($gitLog !== '' ? $gitLog : 'Riwayat Git tidak tersedia.');

        return (empty($modified) && empty($added) && empty($deleted)) ? self::SUCCESS : self::FAILURE;
    }

    private function collectHashes(): array
    {
        $hashes = [];
        $basePath = base_path();

        foreach ($this->watchedDirs as $dir) {
            $fullDir = $basePath.DIRECTORY_SEPARATOR.$dir;
            if (! is_dir($fullDir)) {
                continue;
            }

            $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($fullDir));
            foreach ($iterator as $file) {
                if (! $file->isFile()) {
                    continue;
                }

                $relative = str_replace('\\', '/', substr($file->getPathname(), strlen($basePath) + 1));
                $hashes[$relative] = hash_file('sha256', $file->getPathname());
            }
        }

        ksort($hashes);

        return $hashes;
    }
}
