<?php

namespace App\Policies;

use App\Models\HelpCsAgent;
use App\Models\HelpTicket;
use App\Models\User;

class HelpTicketPolicy
{
    /**
     * Hanya akun siswa yang dapat melihat daftar tiket miliknya.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'siswa';
    }

    /**
     * Hanya akun siswa yang dapat membuat tiket konsultasi baru.
     */
    public function create(User $user): bool
    {
        return $user->role === 'siswa';
    }

    /**
     * Siswa hanya boleh membuka detail tiket miliknya sendiri.
     */
    public function view(User $user, HelpTicket $ticket): bool
    {
        return $user->role === 'siswa'
            && $ticket->student_id !== null
            && (int) $ticket->student_id === (int) $user->id;
    }

    /**
     * Siswa hanya boleh mengirim pesan pada tiket miliknya sendiri.
     */
    public function sendMessage(User $user, HelpTicket $ticket): bool
    {
        return $this->view($user, $ticket);
    }

    /**
     * Hanya akun staf WebPKL yang tertaut ke HelpCsAgent aktif yang dapat membuka panel tiket CS.
     */
    public function viewAnyAsCs(User $user): bool
    {
        return HelpCsAgent::resolveActiveWebAgent($user) !== null;
    }

    /**
     * CS hanya boleh melihat tiket yang saat ini ditugaskan kepadanya.
     */
    public function viewAsCs(User $user, HelpTicket $ticket): bool
    {
        $agent = HelpCsAgent::resolveActiveWebAgent($user);

        return $agent !== null
            && $ticket->assigned_cs_id !== null
            && (int) $ticket->assigned_cs_id === (int) $agent->id;
    }

    /**
     * CS hanya boleh membalas tiket yang ditugaskan kepadanya.
     */
    public function replyAsCs(User $user, HelpTicket $ticket): bool
    {
        return $this->viewAsCs($user, $ticket);
    }

    /**
     * CS hanya boleh mengubah status tiket yang ditugaskan kepadanya.
     */
    public function updateStatusAsCs(User $user, HelpTicket $ticket): bool
    {
        return $this->viewAsCs($user, $ticket);
    }

    /**
     * CS hanya boleh membuka kembali tiket closed yang ditugaskan kepadanya.
     */
    public function reopenAsCs(User $user, HelpTicket $ticket): bool
    {
        return $this->viewAsCs($user, $ticket);
    }

    /**
     * Semua agen CS aktif (Hubin maupun non-Hubin terdaftar) dapat mengelola ketersediaan & koneksi Telegram miliknya.
     */
    public function manageTelegramAsCs(User $user): bool
    {
        return HelpCsAgent::resolveActiveWebAgent($user) !== null;
    }

    /**
     * Mengizinkan akun hubin aktif mendaftarkan profil CS awal jika belum memiliki record HelpCsAgent.
     */
    public function activateAsCs(User $user): bool
    {
        return $this->manageAgents($user);
    }

    /**
     * Hanya akun hubin aktif yang berhak mengelola daftar agen CS, hak akses, dan nama tampilan agen.
     */
    public function manageAgents(User $user): bool
    {
        if ($user->role !== 'hubin') {
            return false;
        }

        $status = $user->getAttribute('status');

        return $status === null || $status === 'aktif';
    }

    /**
     * Hanya akun hubin aktif yang dapat memantau ringkasan dan seluruh tiket lintas agen secara read-only.
     * Hak ini tidak otomatis memberi izin membalas atau mengubah tiket milik agen lain.
     */
    public function viewCrossAgentTickets(User $user): bool
    {
        return $this->manageAgents($user);
    }
}
