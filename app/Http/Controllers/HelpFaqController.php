<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\InteractsWithHelpFaqs;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HelpFaqController extends Controller
{
    use InteractsWithHelpFaqs;

    /**
     * Mengambil daftar FAQ aktif yang terurut beserta filter pencarian dan kategori.
     */
    public function index(Request $request): JsonResponse
    {
        if ($unauthorized = $this->ensureSiswaUser($request)) {
            return $unauthorized;
        }

        return $this->handleFaqIndex($request);
    }

    /**
     * Mengambil detail jawaban satu FAQ berdasarkan ID (hanya jika aktif).
     */
    public function show(Request $request, int $id): JsonResponse
    {
        if ($unauthorized = $this->ensureSiswaUser($request)) {
            return $unauthorized;
        }

        return $this->handleFaqShow($id);
    }

    private function ensureSiswaUser(Request $request): ?JsonResponse
    {
        $user = $request->user();

        if (! $user instanceof User) {
            return response()->json([
                'ok' => false,
                'message' => 'Silakan login terlebih dahulu.',
                'data' => null,
            ], 401);
        }

        if ($user->role !== 'siswa') {
            return response()->json([
                'ok' => false,
                'message' => 'Akses ditolak. Endpoint ini khusus untuk siswa.',
                'data' => null,
            ], 403);
        }

        return null;
    }
}
