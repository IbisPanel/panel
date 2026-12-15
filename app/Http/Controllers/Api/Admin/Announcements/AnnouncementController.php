<?php

declare(strict_types=1);

namespace IbisPanel\Http\Controllers\Api\Admin\Announcements;

use Carbon\CarbonImmutable;
use IbisPanel\Http\Controllers\Api\Admin\AdminApiController;
use IbisPanel\Models\Announcement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Knuckles\Scribe\Attributes\Endpoint;
use Knuckles\Scribe\Attributes\Group;
use Knuckles\Scribe\Attributes\Response as ScribeResponse;
use Knuckles\Scribe\Attributes\Subgroup;

#[Group('Admin API', 'Root administrator endpoints for managing panel configuration and resources.')]
#[Subgroup('Announcements', 'Manage dashboard notices.')]
class AnnouncementController extends AdminApiController
{
    #[Endpoint('List announcements', 'Returns administrator-managed announcements, including drafts and scheduled notices.')]
    #[ScribeResponse(['data' => [['id' => 1, 'title' => 'Maintenance', 'body' => 'Planned work', 'type' => 'info', 'published' => true, 'dismissible' => true, 'starts_at' => null, 'expires_at' => null, 'status' => 'live']], 'current_page' => 1, 'total' => 1], description: 'Announcements and effective publication status returned.')]
    public function index(): JsonResponse
    {
        return response()->json(Announcement::query()->latest('id')->paginate(50)->through($this->present(...)));
    }

    #[Endpoint('Create announcement', 'Creates a dashboard announcement.')]
    #[ScribeResponse(['id' => 1, 'title' => 'Maintenance', 'body' => 'Planned work', 'type' => 'info', 'published' => false, 'dismissible' => true, 'starts_at' => null, 'expires_at' => null, 'status' => 'draft'], status: 201, description: 'Announcement created.')]
    public function store(Request $request): JsonResponse
    {
        return response()->json($this->present(Announcement::query()->create($this->validated($request))), 201);
    }

    #[Endpoint('Update announcement', 'Changes an existing announcement, including its schedule and publication state.')]
    #[ScribeResponse(['id' => 1, 'title' => 'Maintenance', 'body' => 'Planned work', 'type' => 'info', 'published' => true, 'dismissible' => true, 'starts_at' => null, 'expires_at' => null, 'status' => 'live'], description: 'Announcement updated.')]
    public function update(Request $request, Announcement $announcement): JsonResponse
    {
        $values = $this->validated($request);
        $announcement = DB::transaction(function () use ($announcement, $values): Announcement {
            $current = Announcement::query()->lockForUpdate()->findOrFail($announcement->id);
            $current->update($values);
            if ($current->wasChanged(['title', 'body']) || ($current->published && $current->wasChanged('published'))) {
                $current->dismissedBy()->detach();
            }

            return $current;
        });

        return response()->json($this->present($announcement));
    }

    #[Endpoint('Delete announcement', 'Deletes an announcement and its dismissals.')]
    #[ScribeResponse(status: 204, description: 'Announcement deleted.')]
    public function destroy(Announcement $announcement): JsonResponse
    {
        $announcement->delete();

        return response()->json(null, 204);
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'max:5000'],
            'type' => ['required', Rule::in(['info', 'success', 'warning', 'danger'])],
            'published' => ['required', 'boolean'],
            'dismissible' => ['required', 'boolean'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', Rule::when($request->filled('starts_at'), 'after:starts_at')],
        ]);

        foreach (['starts_at', 'expires_at'] as $field) {
            $data[$field] = isset($data[$field]) ? CarbonImmutable::parse($data[$field], config('app.timezone'))->setTimezone(config('app.timezone')) : null;
        }

        return $data;
    }

    private function present(Announcement $announcement): array
    {
        return [...$announcement->toArray(), 'status' => $announcement->publicationStatus()];
    }
}
