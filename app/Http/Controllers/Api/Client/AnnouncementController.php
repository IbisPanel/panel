<?php

declare(strict_types=1);

namespace IbisPanel\Http\Controllers\Api\Client;

use IbisPanel\Models\Announcement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Response as ScribeResponse;
use Knuckles\Scribe\Attributes\Subgroup;

#[Group('Client API', 'Endpoints authenticated as a panel user using a client API token.')]
#[Subgroup('Announcements', 'Read and dismiss active dashboard notices.')]
class AnnouncementController extends ClientApiController
{
    #[Endpoint('List active announcements', 'Returns currently published notices that this user has not dismissed.')]
    #[ScribeResponse([['id' => 1, 'title' => 'Maintenance', 'body' => 'Planned work', 'type' => 'info', 'published' => true, 'dismissible' => true, 'starts_at' => null, 'expires_at' => null]], description: 'Active announcements returned.')]
    public function index(Request $request): JsonResponse
    {
        $items = Announcement::query()->active()
            ->where(fn ($query) => $query->where('dismissible', false)
                ->orWhereDoesntHave('dismissedBy', fn ($users) => $users->whereKey($request->user()->id)))
            ->latest('id')->get();

        return response()->json($items)->header('Cache-Control', 'private, no-store');
    }

    #[Endpoint('Dismiss announcement', 'Hides a dismissible announcement for the current user.')]
    #[ScribeResponse(status: 204, description: 'Announcement dismissed.')]
    public function dismiss(Request $request, Announcement $announcement): JsonResponse
    {
        DB::transaction(function () use ($request, $announcement): void {
            $current = Announcement::query()->active()->where('dismissible', true)->lockForUpdate()->findOrFail($announcement->id);
            DB::table('announcement_dismissals')->insertOrIgnore([
                'announcement_id' => $current->id,
                'user_id' => $request->user()->id,
            ]);
        });

        return response()->json(null, 204);
    }
}
