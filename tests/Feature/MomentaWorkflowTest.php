<?php

namespace Tests\Feature;

use App\Models\Timeline;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MomentaWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_timeline_title_updates_keep_the_existing_slug(): void
    {
        $user = User::factory()->create();
        $timeline = $user->timelines()->create([
            'title' => 'Original title',
            'slug' => 'original-title',
            'type' => 'personal',
            'visibility' => 'private',
        ]);

        $this->actingAs($user)->put(route('timelines.update', $timeline), [
            'title' => 'Renamed title',
            'type' => 'project',
            'visibility' => 'public',
        ]);

        $this->assertSame('original-title', $timeline->refresh()->slug);
        $this->assertSame('Renamed title', $timeline->title);
    }

    public function test_registration_and_login_normalize_username_and_email_case(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Case User',
            'username' => 'CaseUser',
            'email' => 'Case@Example.test',
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
        ]);

        $user = User::where('email', 'case@example.test')->firstOrFail();
        $this->assertSame('caseuser', $user->username);

        $this->post(route('logout'));
        $this->post(route('login.store'), [
            'login' => 'CASE@EXAMPLE.TEST',
            'password' => 'correct-horse-battery',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'));
        $this->post(route('login.store'), [
            'login' => 'CASEUSER',
            'password' => 'correct-horse-battery',
        ]);
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'));
        $this->post(route('register.store'), [
            'name' => 'Duplicate',
            'username' => 'caseuser',
            'email' => 'duplicate@example.test',
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
        ])->assertSessionHasErrors('username');
    }

    public function test_database_identity_uniqueness_is_case_insensitive(): void
    {
        User::factory()->create([
            'username' => 'same-name',
            'email' => 'same@example.test',
        ]);

        $this->expectException(\Illuminate\Database\QueryException::class);
        DB::table('users')->insert([
            'name' => 'Duplicate',
            'username' => 'SAME-NAME',
            'email' => 'other@example.test',
            'password' => Hash::make('password'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_a_user_can_register_log_in_and_log_out(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Avery Example',
            'username' => 'avery',
            'email' => 'avery@example.test',
            'password' => 'correct-horse-battery',
            'password_confirmation' => 'correct-horse-battery',
        ]);

        $user = User::where('email', 'avery@example.test')->firstOrFail();
        $this->assertTrue(Hash::check('correct-horse-battery', $user->password));
        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->assertGuest();

        $this->post(route('login.store'), [
            'login' => 'avery',
            'password' => 'correct-horse-battery',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_validates_unique_identity_and_password_confirmation(): void
    {
        User::factory()->create(['username' => 'taken', 'email' => 'taken@example.test']);

        $this->from(route('register'))->post(route('register.store'), [
            'name' => 'Another Person',
            'username' => 'taken',
            'email' => 'taken@example.test',
            'password' => 'password-123',
            'password_confirmation' => 'different-password',
        ])->assertSessionHasErrors(['username', 'email', 'password']);
    }

    public function test_a_user_can_manage_their_timelines_and_events(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post(route('timelines.store'), [
            'title' => 'My First Chapter',
            'description' => 'A collection of beginnings.',
            'type' => 'personal',
            'visibility' => 'private',
        ])->assertRedirect();

        $timeline = $user->timelines()->firstOrFail();
        $this->assertSame('my-first-chapter', $timeline->slug);

        $this->put(route('timelines.update', $timeline), [
            'title' => 'A New Chapter',
            'description' => 'Updated context.',
            'type' => 'project',
            'visibility' => 'public',
        ])->assertRedirect(route('timelines.show', $timeline));

        $this->post(route('events.store', $timeline), [
            'title' => 'Later moment',
            'description' => 'This happened second.',
            'event_date' => '2024-06-01',
        ])->assertRedirect(route('timelines.show', $timeline));
        $later = $timeline->events()->firstOrFail();

        $this->post(route('events.store', $timeline), [
            'title' => 'Earlier moment',
            'description' => null,
            'event_date' => '2022-01-15',
        ])->assertRedirect(route('timelines.show', $timeline));

        $this->get(route('timelines.show', $timeline))
            ->assertOk()
            ->assertSeeInOrder(['Earlier moment', 'Later moment']);

        $this->put(route('events.update', [$timeline, $later]), [
            'title' => 'Edited later moment',
            'description' => 'A revised note.',
            'event_date' => '2024-06-02',
        ])->assertRedirect(route('timelines.show', $timeline));
        $this->assertDatabaseHas('events', ['id' => $later->id, 'title' => 'Edited later moment']);

        $this->delete(route('events.destroy', [$timeline, $later]))
            ->assertRedirect(route('timelines.show', $timeline));
        $this->assertDatabaseMissing('events', ['id' => $later->id]);

        $this->delete(route('timelines.destroy', $timeline))->assertRedirect(route('dashboard'));
        $this->assertDatabaseMissing('timelines', ['id' => $timeline->id]);
    }

    public function test_same_date_events_have_a_stable_secondary_order(): void
    {
        $timeline = Timeline::factory()->create();
        $first = $timeline->events()->create(['title' => 'First', 'event_date' => '2024-02-01', 'position' => 1]);
        $second = $timeline->events()->create(['title' => 'Second', 'event_date' => '2024-02-01', 'position' => 2]);

        $this->actingAs($timeline->user)
            ->get(route('timelines.show', $timeline))
            ->assertSeeInOrder([$first->title, $second->title]);
    }

    public function test_timeline_slugs_are_unique_per_owner(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        foreach (['First story', 'First story'] as $title) {
            $this->post(route('timelines.store'), [
                'title' => $title,
                'type' => 'personal',
                'visibility' => 'private',
            ])->assertRedirect();
        }

        $this->assertSame(
            ['first-story', 'first-story-2'],
            $user->timelines()->orderBy('id')->pluck('slug')->all(),
        );
    }

    public function test_public_timelines_are_shareable_and_private_timelines_are_not_exposed(): void
    {
        $owner = User::factory()->create();
        $public = $owner->timelines()->create([
            'title' => 'Open Story',
            'slug' => 'open-story',
            'type' => 'historical',
            'visibility' => 'public',
        ]);
        $private = $owner->timelines()->create([
            'title' => 'Quiet Notes',
            'slug' => 'quiet-notes',
            'type' => 'personal',
            'visibility' => 'private',
        ]);
        $public->events()->create(['title' => 'A public moment', 'event_date' => '2020-04-03']);
        $private->events()->create(['title' => 'A private moment', 'event_date' => '2020-05-04']);

        $this->get(route('timelines.public', ['user' => $owner->username, 'slug' => 'open-story']))
            ->assertOk()
            ->assertSee('A public moment')
            ->assertDontSee($owner->email);

        $this->get(route('timelines.public', ['user' => $owner->username, 'slug' => 'quiet-notes']))
            ->assertNotFound()
            ->assertDontSee('A private moment');
    }

    public function test_users_cannot_access_other_users_timelines_or_events(): void
    {
        $owner = User::factory()->create();
        $timeline = $owner->timelines()->create([
            'title' => 'Private notes',
            'slug' => 'private-notes',
            'type' => 'personal',
            'visibility' => 'private',
        ]);
        $event = $timeline->events()->create(['title' => 'Private event', 'event_date' => '2023-08-01']);
        $otherUser = User::factory()->create();
        $this->actingAs($otherUser);

        $this->get(route('timelines.show', $timeline))->assertNotFound();
        $this->get(route('timelines.edit', $timeline))->assertNotFound();
        $this->put(route('timelines.update', $timeline), [
            'title' => 'Hijacked',
            'type' => 'personal',
            'visibility' => 'public',
        ])->assertNotFound();
        $this->delete(route('timelines.destroy', $timeline))->assertNotFound();
        $this->put(route('events.update', [$timeline, $event]), [
            'title' => 'Hijacked',
            'event_date' => '2023-08-01',
        ])->assertNotFound();
        $this->delete(route('events.destroy', [$timeline, $event]))->assertNotFound();

        $this->assertDatabaseHas('timelines', ['id' => $timeline->id, 'title' => 'Private notes']);
        $this->assertDatabaseHas('events', ['id' => $event->id, 'title' => 'Private event']);
    }

    public function test_timeline_and_event_input_is_validated(): void
    {
        $this->actingAs(User::factory()->create());

        $this->from(route('timelines.create'))->post(route('timelines.store'), [
            'title' => '',
            'type' => 'unknown',
            'visibility' => 'unlisted',
        ])->assertSessionHasErrors(['title', 'type', 'visibility']);

        $timeline = Timeline::factory()->create(['user_id' => auth()->id()]);
        $this->from(route('timelines.show', $timeline))->post(route('events.store', $timeline), [
            'title' => '',
            'event_date' => 'not-a-date',
        ])->assertSessionHasErrors(['title', 'event_date']);

        $event = $timeline->events()->create(['title' => 'Existing event', 'event_date' => '2024-01-01']);
        $this->from(route('timelines.show', $timeline))
            ->put(route('events.update', [$timeline, $event]), [
                '_event_id' => $event->id,
                'title' => '',
                'event_date' => 'not-a-date',
            ])
            ->assertSessionHasErrors(['title', 'event_date']);
    }
}
