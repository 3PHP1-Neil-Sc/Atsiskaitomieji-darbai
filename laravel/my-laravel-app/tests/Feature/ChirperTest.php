<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChirperTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_the_feed_and_student_footer(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee(config('app.name'))
            ->assertSee('Neilas Sceponavicius')
            ->assertSee('3PHP-1 klasė');
    }

    public function test_guest_cannot_create_a_chirp(): void
    {
        $this->post(route('chirps.store'), ['message' => 'Labas'])
            ->assertRedirect(route('login'));
    }

    public function test_user_can_register_and_post_a_chirp(): void
    {
        $this->post(route('register'), [
            'name' => 'Tomas Mokinys',
            'email' => 'tomas@example.com',
            'password' => 'slaptazodis123',
            'password_confirmation' => 'slaptazodis123',
        ])->assertRedirect(route('chirps.index'));

        $user = User::where('email', 'tomas@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);

        $this->post(route('chirps.store'), ['message' => 'Mano pirmas įrašas!'])
            ->assertRedirect(route('chirps.index'));

        $this->assertDatabaseHas('chirps', [
            'user_id' => $user->id,
            'message' => 'Mano pirmas įrašas!',
        ]);
    }

    public function test_user_can_log_in_and_log_out(): void
    {
        $user = User::factory()->create(['password' => 'slaptazodis123']);

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'slaptazodis123',
        ])->assertRedirect(route('chirps.index'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('chirps.index'));
        $this->assertGuest();
    }

    public function test_user_can_update_and_delete_their_chirp(): void
    {
        $user = User::factory()->create();
        $chirp = $user->chirps()->create(['message' => 'Senas tekstas']);

        $this->actingAs($user)
            ->put(route('chirps.update', $chirp), ['message' => 'Naujas tekstas'])
            ->assertRedirect(route('chirps.index'));

        $this->assertDatabaseHas('chirps', ['id' => $chirp->id, 'message' => 'Naujas tekstas']);

        $this->delete(route('chirps.destroy', $chirp))
            ->assertRedirect(route('chirps.index'));

        $this->assertDatabaseMissing('chirps', ['id' => $chirp->id]);
    }

    public function test_user_cannot_edit_another_users_chirp(): void
    {
        $author = User::factory()->create();
        $chirp = $author->chirps()->create(['message' => 'Privatus įrašas']);

        $this->actingAs(User::factory()->create())
            ->get(route('chirps.edit', $chirp))
            ->assertForbidden();
    }
}
