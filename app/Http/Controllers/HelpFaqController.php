<?php

namespace App\Http\Controllers;

use App\Models\HelpFaq;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class HelpFaqController extends Controller
{
    private const DEFAULT_LIMIT = 50;

    /**
     * Mengambil daftar FAQ aktif yang terurut beserta filter pencarian dan kategori.
     */
    public function index(Request $request): JsonResponse
    {
        if ($unauthorized = $this->ensureSiswaUser($request)) {
            return $unauthorized;
        }

        $validator = Validator::make($request->query(), [
            'q' => ['nullable', 'string', 'max:120'],
            'search' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:80'],
            'limit' => ['nullable', 'integer', 'between:1,100'],
        ], [
            'q.string' => 'Kata kunci pencarian harus berupa teks.',
            'q.max' => 'Kata kunci pencarian maksimal 120 karakter.',
            'search.string' => 'Kata kunci pencarian harus berupa teks.',
            'search.max' => 'Kata kunci pencarian maksimal 120 karakter.',
            'category.string' => 'Kategori FAQ harus berupa teks.',
            'category.max' => 'Kategori FAQ maksimal 80 karakter.',
            'limit.integer' => 'Batas jumlah FAQ harus berupa bilangan bulat.',
            'limit.between' => 'Batas jumlah FAQ harus antara 1 sampai 100.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'ok' => false,
                'message' => 'Parameter pencarian FAQ tidak valid.',
                'data' => [],
                'errors' => $validator->errors()->toArray(),
            ], 422);
        }

        $validated = $validator->validated();
        $keyword = trim((string) ($validated['q'] ?? $validated['search'] ?? ''));
        $category = trim((string) ($validated['category'] ?? ''));
        $limit = isset($validated['limit']) ? (int) $validated['limit'] : self::DEFAULT_LIMIT;

        $query = HelpFaq::query()
            ->active()
            ->ordered()
            ->select(['id', 'question', 'category', 'sort_order']);

        if ($category !== '') {
            $query->where('category', $category);
        }

        if ($keyword !== '') {
            $escapedKeyword = addcslashes($keyword, '\\%_');
            $likePattern = "%{$escapedKeyword}%";

            $query->where(function ($subQuery) use ($likePattern): void {
                $subQuery
                    ->where('question', 'like', $likePattern)
                    ->orWhere('category', 'like', $likePattern);
            });
        }

        $faqs = $query->limit($limit)->get();

        $categories = HelpFaq::query()
            ->active()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->values();

        return response()->json([
            'ok' => true,
            'message' => 'Daftar FAQ berhasil dimuat.',
            'data' => $faqs,
            'meta' => [
                'total' => $faqs->count(),
                'limit' => $limit,
                'categories' => $categories,
                'filters' => [
                    'q' => $keyword !== '' ? $keyword : null,
                    'category' => $category !== '' ? $category : null,
                ],
            ],
        ], 200);
    }

    /**
     * Mengambil detail jawaban satu FAQ berdasarkan ID (hanya jika aktif).
     */
    public function show(Request $request, int $id): JsonResponse
    {
        if ($unauthorized = $this->ensureSiswaUser($request)) {
            return $unauthorized;
        }

        if ($id < 1) {
            return response()->json([
                'ok' => false,
                'message' => 'ID FAQ tidak valid.',
                'data' => null,
            ], 422);
        }

        $faq = HelpFaq::query()
            ->active()
            ->select(['id', 'question', 'answer', 'category', 'sort_order', 'updated_at'])
            ->find($id);

        if (! $faq) {
            return response()->json([
                'ok' => false,
                'message' => 'FAQ tidak ditemukan atau tidak aktif.',
                'data' => null,
            ], 404);
        }

        return response()->json([
            'ok' => true,
            'message' => 'Detail FAQ berhasil dimuat.',
            'data' => $faq,
        ], 200);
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
