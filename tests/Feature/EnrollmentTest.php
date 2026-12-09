<?php

namespace Tests\Feature;

use App\Models\Enrollment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesSchoolData;
use Tests\TestCase;

class EnrollmentTest extends TestCase
{
    use RefreshDatabase, CreatesSchoolData;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function enroll($class, $student)
    {
        return Enrollment::create([
            'student_id' => $student->id,
            'school_class_id' => $class->id,
            'academic_year' => $class->academic_year,
            'enrollment_date' => '2026-12-01',
            'status' => 'Enrolled',
        ]);
    }

    public function test_admin_can_enroll_a_student(): void
    {
        $class = $this->makeClass(['max_students' => 2]);
        $student = $this->makeStudent();

        $this->actingAs($this->makeUser('admin'))
            ->post(route('enrollments.store', $class), [
                'student_id' => $student->id,
                'enrollment_date' => '2026-12-01',
            ])
            ->assertRedirect(route('classes.show', $class));

        $this->assertDatabaseHas('enrollments', [
            'student_id' => $student->id,
            'school_class_id' => $class->id,
            'status' => 'Enrolled',
        ]);
    }

    public function test_class_capacity_is_enforced(): void
    {
        $class = $this->makeClass(['max_students' => 1]);
        $this->enroll($class, $this->makeStudent());

        $second = $this->makeStudent();

        $this->actingAs($this->makeUser('admin'))
            ->post(route('enrollments.store', $class), [
                'student_id' => $second->id,
                'enrollment_date' => '2026-12-01',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('enrollments', 1);
    }

    public function test_same_student_cannot_be_enrolled_twice(): void
    {
        $class = $this->makeClass();
        $student = $this->makeStudent();
        $this->enroll($class, $student);

        $this->actingAs($this->makeUser('admin'))
            ->post(route('enrollments.store', $class), [
                'student_id' => $student->id,
                'enrollment_date' => '2026-12-01',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('enrollments', 1);
    }

    public function test_enrollment_status_can_be_changed(): void
    {
        $class = $this->makeClass();
        $enrollment = $this->enroll($class, $this->makeStudent());

        $this->actingAs($this->makeUser('admin'))
            ->patch(route('enrollments.status', $enrollment), ['status' => 'Completed'])
            ->assertSessionHas('success');

        $this->assertSame('Completed', $enrollment->fresh()->status);
    }

    public function test_cancelled_student_cannot_return_to_a_full_class(): void
    {
        $class = $this->makeClass(['max_students' => 1]);

        $cancelled = $this->enroll($class, $this->makeStudent());
        $cancelled->update(['status' => 'Cancelled']);

        $this->enroll($class, $this->makeStudent());

        $this->actingAs($this->makeUser('admin'))
            ->patch(route('enrollments.status', $cancelled), ['status' => 'Enrolled'])
            ->assertSessionHas('error');

        $this->assertSame('Cancelled', $cancelled->fresh()->status);
    }
}
