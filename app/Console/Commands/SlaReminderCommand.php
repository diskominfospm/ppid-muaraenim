<?php

namespace App\Console\Commands;

use App\Mail\JatuhTempoReminder;
use App\Models\Permohonan;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SlaReminderCommand extends Command
{
    protected $signature = 'ppid:sla-reminder';
    protected $description = 'Kirim reminder email untuk permohonan yang mendekati jatuh tempo (2 hari sebelum)';

    public function handle(): void
    {
        // Cari permohonan yang jatuh tempo 2 hari lagi dan belum selesai
        $tanggalTarget = now()->addDays(2)->toDateString();

        $permohonans = Permohonan::with('user')
            ->whereNotIn('status', ['dikabulkan', 'dikabulkan_sebagian', 'ditolak', 'selesai'])
            ->where(function ($q) use ($tanggalTarget) {
                $q->where(function ($q2) use ($tanggalTarget) {
                    $q2->whereNull('tanggal_perpanjangan')
                        ->whereDate('tanggal_jatuh_tempo', $tanggalTarget);
                })->orWhereDate('tanggal_perpanjangan', $tanggalTarget);
            })
            ->get();

        if ($permohonans->isEmpty()) {
            $this->info('Tidak ada permohonan yang mendekati jatuh tempo.');
            return;
        }

        // Kirim ke PPID Utama + admin
        $admins = User::whereHas('roles', fn($q) => $q->whereIn('name', ['admin', 'ppid_utama']))->get();

        foreach ($permohonans as $permohonan) {
            $recipients = $admins->pluck('email')->toArray();

            // Juga kirim ke ppid_pelaksana terkait jika ada disposisi
            if ($permohonan->opd_disposisi_id) {
                $pelaksana = User::whereHas('roles', fn($q) => $q->where('name', 'ppid_pelaksana'))
                    ->where('opd_id', $permohonan->opd_disposisi_id)
                    ->pluck('email')
                    ->toArray();
                $recipients = array_merge($recipients, $pelaksana);
            }

            foreach (array_unique($recipients) as $email) {
                try {
                    Mail::to($email)->send(new JatuhTempoReminder($permohonan));
                } catch (\Exception $e) {
                    $this->error("Gagal kirim ke {$email}: " . $e->getMessage());
                }
            }

            $this->info("Reminder sent for: {$permohonan->nomor_registrasi}");
        }

        $this->info("Total: {$permohonans->count()} permohonan di-remind.");
    }
}
