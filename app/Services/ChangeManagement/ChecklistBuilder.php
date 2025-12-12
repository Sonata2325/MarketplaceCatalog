<?php

namespace App\Services\ChangeManagement;

class ChecklistBuilder
{
    /**
     * Build a Markdown checklist from impact report.
     *
     * @param array $impact Output of DependencyScanner::scan
     * @param string|null $tag Optional tag/label for this change
     * @return string Markdown content
     */
    public function buildMarkdown(array $impact, ?string $tag = null): string
    {
        $title = 'Checklist Verifikasi Perubahan';
        if ($tag) {
            $title .= " — {$tag}";
        }

        $md = "# {$title}\n\n";
        $md .= "Tanggal: " . now()->toDateTimeString() . "\n\n";

        $md .= "## Ringkasan Dampak\n";
        $md .= "- Total file terdampak: " . count($impact['files'] ?? []) . "\n";
        $md .= "- Kunci konfigurasi terkait: " . implode(', ', $impact['config_keys'] ?? []) . "\n\n";

        $md .= "## File/Modul Terdampak\n";
        foreach (($impact['by_module'] ?? []) as $module => $files) {
            if (empty($files)) continue;
            $md .= "- {$module}:\n";
            foreach ($files as $f) {
                $md .= "  - [ ] {$f}\n";
            }
        }
        $md .= "\n";

        $md .= "## Dokumentasi Terkait\n";
        $docs = $impact['docs'] ?? [];
        if (empty($docs)) {
            $md .= "- [ ] Perbarui README/CHANGELOG/dokumen di folder docs/ bila relevan\n\n";
        } else {
            foreach ($docs as $d) {
                $md .= "- [ ] {$d}\n";
            }
            $md .= "\n";
        }

        $md .= "## Test Case yang Perlu Dicek/Ubah\n";
        $tests = $impact['by_module']['Tests'] ?? [];
        if (empty($tests)) {
            $md .= "- [ ] Tambahkan/ubah test terkait fitur yang diubah\n\n";
        } else {
            foreach ($tests as $t) {
                $md .= "- [ ] {$t}\n";
            }
            $md .= "\n";
        }

        $md .= "## Konfigurasi Dependen\n";
        $keys = $impact['config_keys'] ?? [];
        if (empty($keys)) {
            $md .= "- [ ] Review tidak diperlukan (tidak ada kunci config/env terdeteksi)\n\n";
        } else {
            foreach ($keys as $k) {
                $md .= "- [ ] Pastikan konfigurasi untuk `{$k}` sudah benar\n";
            }
            $md .= "\n";
        }

        $md .= "## Prosedur Standar\n";
        $md .= "- [ ] Validasi perubahan di environment development (lint, build, migrate, seed bila perlu)\n";
        $md .= "- [ ] Jalankan regression testing menyeluruh (Feature + Unit)\n";
        $md .= "- [ ] Pastikan backward compatibility (API/route/contract tidak rusak)\n";
        $md .= "- [ ] Perbarui dokumentasi bersamaan dengan perubahan kode\n";
        $md .= "- [ ] Komunikasikan perubahan ke tim (release notes/notification)\n\n";

        $md .= "---\n";
        $md .= "Checklist dihasilkan otomatis oleh Change Management System.\n";

        return $md;
    }
}

