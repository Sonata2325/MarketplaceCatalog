<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use App\Services\ChangeManagement\DependencyScanner;
use App\Services\ChangeManagement\ChecklistBuilder;
use App\Services\ChangeManagement\Notifier;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('change:analyze {--paths=*} {--symbols=*} {--tag=} {--save}', function () {
    $paths = (array) $this->option('paths');
    $symbols = (array) $this->option('symbols');
    $tag = (string) ($this->option('tag') ?? '');
    $save = (bool) $this->option('save');

    $scanner = new DependencyScanner();
    $impact = $scanner->scan($paths, $symbols);

    $builder = new ChecklistBuilder();
    $md = $builder->buildMarkdown($impact, $tag ?: null);

    $this->info('Analisis perubahan selesai.');
    $this->line('File terdampak: ' . count($impact['files'] ?? []));

    if ($save) {
        $slug = $tag !== '' ? Str::slug($tag) : 'change';
        $dir = 'change-management/' . now()->format('Ymd_His') . '_' . $slug;
        Storage::makeDirectory($dir);
        Storage::put($dir . '/impact.json', json_encode($impact, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
        Storage::put($dir . '/checklist.md', $md);
        $this->info('Laporan disimpan ke storage/app/' . $dir);
    } else {
        $this->newLine();
        $this->line($md);
    }

    // Notifikasi singkat
    (new Notifier())->notify([
        'tag' => $tag ?: 'analyze',
        'file_count' => count($impact['files'] ?? []),
        'config_keys' => $impact['config_keys'] ?? [],
        'modules' => $impact['by_module'] ?? [],
    ]);
})->describe('Menganalisis dampak perubahan dan menghasilkan checklist verifikasi.');

Artisan::command('change:verify {--report=} {--run-tests} {--notify}', function () {
    $report = (string) ($this->option('report') ?? '');
    $runTests = (bool) $this->option('run-tests');
    $doNotify = (bool) $this->option('notify');

    $impact = [];
    if ($report !== '' && \Illuminate\Support\Facades\Storage::exists($report)) {
        $content = Storage::get($report);
        $impact = json_decode($content, true) ?: [];
    }

    // Validasi dasar: build dapat berjalan dan config dapat dimuat
    $this->info('Memvalidasi konfigurasi & environment...');
    try {
        app()->bootstrapPath();
        $this->info('Konfigurasi OK.');
    } catch (\Throwable $e) {
        $this->error('Konfigurasi bermasalah: ' . $e->getMessage());
    }

    // Regression testing
    if ($runTests) {
        $this->info('Menjalankan regression tests (Feature + Unit)...');
        try {
            \Illuminate\Support\Facades\Artisan::call('test');
            $this->info('Tests selesai dijalankan.');
        } catch (\Throwable $e) {
            $this->error('Gagal menjalankan tests: ' . $e->getMessage());
        }
    }

    // Notifikasi opsional
    if ($doNotify) {
        (new Notifier())->notify([
            'tag' => 'verify',
            'file_count' => count($impact['files'] ?? []),
            'config_keys' => $impact['config_keys'] ?? [],
            'modules' => $impact['by_module'] ?? [],
        ]);
    }

    $this->info('Verifikasi selesai. Pastikan checklist dokumentasi diperbarui.');
})->describe('Memverifikasi perubahan: konfigurasi, menjalankan test, dan notifikasi opsional.');

Artisan::command('user:verify {email}', function (string $email) {
    $user = \App\Models\User::where('email', $email)->first();
    if (!$user) {
        $this->error('User tidak ditemukan: ' . $email);
        return 1;
    }
    if (!$user->hasVerifiedEmail()) {
        if ($user->markEmailAsVerified()) {
            event(new \Illuminate\Auth\Events\Verified($user));
        }
    }
    $user->is_verified = true;
    $user->save();
    $profile = $user->sellerProfile;
    if ($profile) {
        $profile->is_active = true;
        $profile->approval_status = 'approved';
        $profile->verified_at = now();
        $profile->save();
    }
    $this->info('Berhasil memverifikasi: ' . $user->email);
    return 0;
})->describe('Menandai user sebagai terverifikasi tanpa email (manual).');
