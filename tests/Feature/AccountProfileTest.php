<?php

namespace Tests\Feature;

use App\Filament\Pages\Auth\EditProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class AccountProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_update_their_name_and_email(): void
    {
        $user = User::factory()->create([
            'name' => 'Original Name',
            'email' => 'original@example.test',
        ]);
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->fillForm([
                'name' => 'Updated Name',
                'email' => 'updated@example.test',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $user->refresh();
        $this->assertSame('Updated Name', $user->name);
        $this->assertSame('updated@example.test', $user->email);
    }

    public function test_admin_can_change_their_password_with_correct_current_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('old-password-123')]);
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->fillForm([
                'name' => $user->name,
                'email' => $user->email,
                'current_password' => 'old-password-123',
                'password' => 'brand-new-password-456',
                'passwordConfirmation' => 'brand-new-password-456',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $user->refresh();
        $this->assertTrue(Hash::check('brand-new-password-456', $user->password));
        $this->assertFalse(Hash::check('old-password-123', $user->password));
    }

    public function test_changing_password_fails_with_wrong_current_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('old-password-123')]);
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->fillForm([
                'name' => $user->name,
                'email' => $user->email,
                'current_password' => 'totally-wrong-password',
                'password' => 'brand-new-password-456',
                'passwordConfirmation' => 'brand-new-password-456',
            ])
            ->call('save')
            ->assertHasFormErrors(['current_password']);

        $this->assertTrue(Hash::check('old-password-123', $user->refresh()->password));
    }

    public function test_changing_password_requires_current_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('old-password-123')]);
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->fillForm([
                'name' => $user->name,
                'email' => $user->email,
                'current_password' => '',
                'password' => 'brand-new-password-456',
                'passwordConfirmation' => 'brand-new-password-456',
            ])
            ->call('save')
            ->assertHasFormErrors(['current_password']);
    }

    public function test_password_confirmation_must_match(): void
    {
        $user = User::factory()->create(['password' => Hash::make('old-password-123')]);
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->fillForm([
                'name' => $user->name,
                'email' => $user->email,
                'current_password' => 'old-password-123',
                'password' => 'brand-new-password-456',
                'passwordConfirmation' => 'does-not-match',
            ])
            ->call('save')
            ->assertHasFormErrors(['password']);
    }

    public function test_email_must_be_unique_across_admin_accounts(): void
    {
        User::factory()->create(['email' => 'taken@example.test']);
        $user = User::factory()->create(['email' => 'mine@example.test']);
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->fillForm([
                'name' => $user->name,
                'email' => 'taken@example.test',
            ])
            ->call('save')
            ->assertHasFormErrors(['email']);
    }

    public function test_leaving_password_blank_keeps_the_existing_password(): void
    {
        $user = User::factory()->create(['password' => Hash::make('keep-this-password')]);
        $this->actingAs($user);

        Livewire::test(EditProfile::class)
            ->fillForm([
                'name' => 'Renamed Only',
                'email' => $user->email,
                'password' => '',
                'passwordConfirmation' => '',
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $user->refresh();
        $this->assertTrue(Hash::check('keep-this-password', $user->password));
    }

    public function test_profile_page_shows_profile_and_password_tabs_within_the_panel_layout(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->get('/admin/profile');

        $response->assertOk();
        $response->assertSee('Profile');
        $response->assertSee('Password');
        // The full panel layout renders the sidebar navigation; the
        // standalone "simple" auth layout (used by login/password-reset)
        // does not.
        $response->assertSee('fi-sidebar', false);
    }

    public function test_all_three_password_fields_are_visible_up_front(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(EditProfile::class)
            ->assertFormFieldIsVisible('current_password')
            ->assertFormFieldIsVisible('password')
            ->assertFormFieldIsVisible('passwordConfirmation');
    }
}
