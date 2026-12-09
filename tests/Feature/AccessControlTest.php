<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesSchoolData;
use Tests\TestCase;

class AccessControlTest extends TestCase
{
    use RefreshDatabase, CreatesSchoolData;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('students.index'))->assertRedirect(route('login'));
        $this->get(route('payments.index'))->assertRedirect(route('login'));
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@test.local',
            'role' => 'admin',
        ]);

        $this->post(route('login.attempt'), [
            'email' => 'admin@test.local',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected(): void
    {
        User::factory()->create(['email' => 'admin@test.local', 'role' => 'admin']);

        $this->post(route('login.attempt'), [
            'email' => 'admin@test.local',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_teacher_cannot_open_finance_or_admin_pages(): void
    {
        $teacher = $this->makeUser('teacher');

        $this->actingAs($teacher)->get(route('payments.index'))->assertForbidden();
        $this->actingAs($teacher)->get(route('reports.payments'))->assertForbidden();
        $this->actingAs($teacher)->get(route('teachers.index'))->assertForbidden();
        $this->actingAs($teacher)->get(route('students.create'))->assertForbidden();
    }

    public function test_accountant_cannot_open_academic_pages(): void
    {
        $accountant = $this->makeUser('accountant');

        $this->actingAs($accountant)->get(route('grades.index'))->assertForbidden();
        $this->actingAs($accountant)->get(route('attendances.index'))->assertForbidden();
        $this->actingAs($accountant)->get(route('classes.index'))->assertForbidden();
    }

    public function test_admin_can_open_the_dashboard(): void
    {
        $this->actingAs($this->makeUser('admin'))
            ->get(route('dashboard'))
            ->assertOk();
    }
}
