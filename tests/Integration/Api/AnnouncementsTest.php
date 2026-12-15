<?php

declare(strict_types=1);

use IbisPanel\Models\Announcement;
use IbisPanel\Models\User;
use IbisPanel\Tests\Integration\IntegrationTestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;

uses(IntegrationTestCase::class, DatabaseTransactions::class);

function announcementInput(array $values = []): array
{
    return array_replace([
        'title' => 'Service notice',
        'body' => 'Changes to the service.',
        'type' => 'info',
        'published' => false,
        'dismissible' => true,
    ], $values);
}

it('publishes, edits, dismisses per user, republishes and deletes a persisted notice', function (): void {
    $admin = User::factory()->admin()->create();
    $client = User::factory()->create();
    $path = '/api/admin/announcements';
    $feed = '/api/client/announcements';

    $draft = $this->actingAs($admin)->postJson($path, announcementInput())->assertCreated()
        ->assertJsonPath('status', 'draft')->json();
    $id = $draft['id'];
    $this->assertDatabaseHas('announcements', ['id' => $id, 'published' => false]);
    $this->actingAs($client)->getJson($feed)->assertOk()->assertJsonMissing(['id' => $id]);

    $this->actingAs($admin)->putJson("$path/$id", announcementInput(['published' => true]))
        ->assertOk()->assertJsonPath('status', 'live');
    $this->getJson($feed)->assertOk()->assertJsonFragment(['id' => $id]);
    $this->actingAs($client)->getJson($feed)->assertOk()->assertJsonFragment(['id' => $id]);

    $this->postJson("$feed/$id/dismiss")->assertNoContent();
    $this->postJson("$feed/$id/dismiss")->assertNoContent();
    $this->getJson($feed)->assertOk()->assertJsonMissing(['id' => $id]);
    $this->actingAs($admin)->getJson($feed)->assertOk()->assertJsonFragment(['id' => $id]);

    $body = '<script>fixture</script>';
    $this->putJson("$path/$id", announcementInput(['published' => true, 'body' => $body]))->assertOk();
    $this->actingAs($client)->getJson($feed)->assertOk()->assertJsonFragment(['body' => $body]);
    $this->actingAs($admin)->putJson("$path/$id", announcementInput())->assertOk()->assertJsonPath('status', 'draft');
    $this->getJson($feed)->assertOk()->assertJsonMissing(['id' => $id]);
    $this->deleteJson("$path/$id")->assertNoContent();
    $this->assertDatabaseMissing('announcements', ['id' => $id]);
});

it('honors publication boundaries and normalizes timezones', function (): void {
    $this->travelTo(Carbon\CarbonImmutable::parse('2026-12-15T12:00:00Z'));
    $admin = User::factory()->admin()->create();
    $this->actingAs($admin);
    $path = '/api/admin/announcements';

    $expired = $this->postJson($path, announcementInput(['published' => true, 'expires_at' => '2026-12-15T17:30:00+05:30']))
        ->assertCreated()->assertJsonPath('status', 'expired')->json('id');
    $soon = $this->postJson($path, announcementInput([
        'published' => true, 'starts_at' => '2026-12-15T17:31:00+05:30', 'expires_at' => '2026-12-15T17:32:00+05:30',
    ]))->assertCreated()->assertJsonPath('starts_at', '2026-12-15T12:01:00.000000Z')
        ->assertJsonPath('status', 'scheduled')->json('id');

    $this->getJson('/api/client/announcements')->assertOk()->assertJsonMissing(['id' => $expired])->assertJsonMissing(['id' => $soon]);
    $this->postJson("/api/client/announcements/$soon/dismiss")->assertNotFound();
    $this->travel(1)->minute();
    $this->getJson('/api/client/announcements')->assertOk()->assertJsonFragment(['id' => $soon]);
    $this->travel(1)->minute();
    $this->getJson('/api/client/announcements')->assertOk()->assertJsonMissing(['id' => $soon]);
});

it('keeps non-dismissible notices visible and prevents client writes', function (): void {
    $member = User::factory()->create();
    $notice = Announcement::create(announcementInput(['published' => true, 'dismissible' => false]));
    $notice->dismissedBy()->attach($member);
    $this->actingAs($member)->getJson('/api/client/announcements')->assertOk()->assertJsonFragment(['id' => $notice->id]);
    $this->postJson("/api/client/announcements/{$notice->id}/dismiss")->assertNotFound();
    $this->postJson('/api/admin/announcements', announcementInput())->assertForbidden();
    $this->putJson("/api/admin/announcements/{$notice->id}", announcementInput())->assertForbidden();
    $this->deleteJson("/api/admin/announcements/{$notice->id}")->assertForbidden();
});
