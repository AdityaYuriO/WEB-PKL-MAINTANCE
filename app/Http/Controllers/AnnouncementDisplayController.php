<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Services\AnnouncementService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class AnnouncementDisplayController extends Controller
{
    public function __construct(
        private readonly AnnouncementService $announcementService,
    ) {
    }

    public function media(Announcement $announcement): BinaryFileResponse
    {
        $this->authorize('viewMedia', $announcement);

        return $this->announcementService->streamImage($announcement);
    }

    public function dismiss(Request $request, Announcement $announcement): JsonResponse
    {
        $this->authorize('dismiss', $announcement);

        $this->announcementService->dismissForUser($request->user(), $announcement);

        return response()->json([
            'ok' => true,
            'id' => (int) $announcement->id,
            'period_version' => (int) $announcement->period_version,
        ]);
    }
}
