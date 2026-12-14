<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\HelpCenter\HelpWebNotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HelpNotificationController extends Controller
{
    /**
     * Mengembalikan daftar notifikasi WebPKL terbaru serta jumlah pesan Help Center belum dibaca milik pengguna aktif.
     */
    public function poll(Request $request, HelpWebNotificationService $notificationService): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return response()->json([
                'ok' => false,
                'message' => 'Silakan login terlebih dahulu.',
                'data' => null,
            ], 401);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Ringkasan notifikasi berhasil dimuat.',
            'data' => $notificationService->buildPollPayloadForUser($user),
        ], 200);
    }

    /**
     * Menandai satu notifikasi milik pengguna sebagai telah dibaca lalu mengarahkan ke halaman percakapan terkait.
     */
    public function open(Request $request, string $id, HelpWebNotificationService $notificationService): RedirectResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return redirect()->route('login');
        }

        $cleanId = trim($id);
        if ($cleanId === '' || strlen($cleanId) > 64 || ! $notificationService->hasNotificationsTable()) {
            abort(404);
        }

        $notification = $user->notifications()->where('id', $cleanId)->first();
        if (! $notification) {
            abort(404);
        }

        $resolved = $notificationService->resolveSafeRedirectUrlForNotification($user, $notification);

        if ($notification->read_at === null) {
            $notification->markAsRead();
        }

        return redirect()->to($resolved['target_url']);
    }

    /**
     * Menandai satu notifikasi milik pengguna yang sedang login sebagai telah dibaca.
     */
    public function markRead(Request $request, string $id, HelpWebNotificationService $notificationService): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return response()->json([
                'ok' => false,
                'message' => 'Silakan login terlebih dahulu.',
                'data' => null,
            ], 401);
        }

        $cleanId = trim($id);
        if ($cleanId === '' || strlen($cleanId) > 64) {
            return response()->json([
                'ok' => false,
                'message' => 'ID notifikasi tidak valid.',
                'data' => null,
            ], 422);
        }

        if ($notificationService->hasNotificationsTable()) {
            $notification = $user->notifications()->where('id', $cleanId)->first();
            if (! $notification) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Notifikasi tidak ditemukan.',
                    'data' => null,
                ], 404);
            }

            if ($notification->read_at === null) {
                $notification->markAsRead();
            }
        }

        return response()->json([
            'ok' => true,
            'message' => 'Notifikasi ditandai sudah dibaca.',
            'data' => $notificationService->buildPollPayloadForUser($user),
        ], 200);
    }

    /**
     * Menandai seluruh notifikasi milik pengguna yang sedang login sebagai telah dibaca.
     */
    public function markAllRead(Request $request, HelpWebNotificationService $notificationService): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof User) {
            return response()->json([
                'ok' => false,
                'message' => 'Silakan login terlebih dahulu.',
                'data' => null,
            ], 401);
        }

        if ($notificationService->hasNotificationsTable()) {
            $user->unreadNotifications()->update(['read_at' => now()]);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Seluruh notifikasi ditandai sudah dibaca.',
            'data' => $notificationService->buildPollPayloadForUser($user),
        ], 200);
    }
}
