<?php

namespace Tests\Feature;

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RoleMiddlewareAndAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_participant_can_checkout_without_email_confirmation(): void
    {
        Notification::fake();
        Livewire::test(Register::class)
            ->set('name', 'Peserta Sandbox')
            ->set('email', 'sandbox@example.org')
            ->set('password', 'sandbox-password')
            ->set('password_confirmation', 'sandbox-password')
            ->set('terms', true)
            ->call('register')
            ->assertRedirect(route('participant.dashboard'));

        $this->assertAuthenticated();
        $this->get(route('participant.checkout.index'))->assertOk();
        Notification::assertNothingSent();
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function roleDashboardProvider(): array
    {
        return [
            'admin' => ['admin', 'admin.dashboard'],
            'teacher' => ['teacher', 'teacher.dashboard'],
            'operator' => ['operator', 'operator.dashboard'],
            'participant' => ['participant', 'participant.dashboard'],
        ];
    }

    #[DataProvider('roleDashboardProvider')]
    public function test_unauthenticated_users_are_redirected_to_login_for_role_dashboards(string $role, string $routeName): void
    {
        $this->get(route($routeName))
            ->assertRedirect(route('login'));
    }

    #[DataProvider('roleDashboardProvider')]
    public function test_users_can_access_their_own_dashboard_and_are_forbidden_from_others(string $role, string $ownRoute): void
    {
        $user = User::factory()->create(['role' => $role]);

        $this->actingAs($user)
            ->get(route($ownRoute))
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee($user->email)
            ->assertSee($user->roleLabel())
            ->assertSee('Konfirmasi Keluar')
            ->assertSee('Ya, Keluar')
            ->assertSee('Tidak')
            ->assertSee(route('logout'));

        $allRoutes = [
            'admin.dashboard',
            'teacher.dashboard',
            'operator.dashboard',
            'participant.dashboard',
        ];

        foreach ($allRoutes as $routeName) {
            if ($routeName !== $ownRoute) {
                $this->actingAs($user)
                    ->get(route($routeName))
                    ->assertForbidden();
            }
        }
    }

    #[DataProvider('roleDashboardProvider')]
    public function test_login_redirects_each_role_to_its_own_dashboard(string $role, string $expectedRoute): void
    {
        $user = User::factory()->create([
            'role' => $role,
            'password' => 'password123',
        ]);

        Livewire::test(Login::class)
            ->set('email', $user->email)
            ->set('password', 'password123')
            ->call('login')
            ->assertRedirect(route($expectedRoute));
    }

    #[DataProvider('roleDashboardProvider')]
    public function test_authenticated_users_visiting_guest_auth_pages_redirect_to_their_dashboard(string $role, string $expectedRoute): void
    {
        $user = User::factory()->create(['role' => $role]);

        $this->actingAs($user)
            ->get(route('login'))
            ->assertRedirect(route($expectedRoute));

        $this->actingAs($user)
            ->get(route('register'))
            ->assertRedirect(route($expectedRoute));
    }

    public function test_landing_page_shows_register_button_for_guests(): void
    {
        $this->get(route('landing'))
            ->assertOk()
            ->assertSee('Masuk')
            ->assertSee(route('login'))
            ->assertSee('Daftar Sekarang')
            ->assertSee(route('register'))
            ->assertDontSee(route('logout'));
    }

    #[DataProvider('roleDashboardProvider')]
    public function test_landing_page_shows_dashboard_and_logout_buttons_for_authenticated_users(string $role, string $expectedRoute): void
    {
        $user = User::factory()->create(['role' => $role]);

        $this->actingAs($user)
            ->get(route('landing'))
            ->assertOk()
            ->assertSee('Dashboard')
            ->assertSee(route($expectedRoute))
            ->assertSee('Keluar')
            ->assertSee(route('logout'));
    }

    public function test_authenticated_user_can_logout_and_redirect_to_landing(): void
    {
        $user = User::factory()->create(['role' => 'participant']);

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('landing'));

        $this->assertGuest();
    }
}
