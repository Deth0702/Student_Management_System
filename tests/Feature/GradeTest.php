<?php

namespace Tests\Feature;

use App\Models\ClassSubject;
use App\Models\Enrollment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesSchoolData;
use Tests\TestCase;

class GradeTest extends TestCase
{
    use RefreshDatabase, CreatesSchoolData;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function payload($student, $class, $subject, array $overrides = []): array
    {
        return array_merge([
            'student_id' => $student->id,
            'school_class_id' => $class->id,
            'subject_id' => $subject->id,
            'exam_name' => 'Midterm',
            'score' => 80,
            'max_score' => 100,
            'exam_date' => '2026-12-01',
        ], $overrides);
    }

    private function enrollAndAssign($student, $class, $subject): void
    {
        Enrollment::create([
            'student_id' => $student->id,
            'school_class_id' => $class->id,
            'academic_year' => $class->academic_year,
            'enrollment_date' => '2026-12-01',
            'status' => 'Enrolled',
        ]);

        ClassSubject::create([
            'school_class_id' => $class->id,
            'subject_id' => $subject->id,
        ]);
    }

    public function test_teacher_can_record_a_valid_grade(): void
    {
        $student = $this->makeStudent();
        $class = $this->makeClass();
        $subject = $this->makeSubject();
        $this->enrollAndAssign($student, $class, $subject);

        $this->actingAs($this->makeUser('teacher'))
            ->post(route('grades.store'), $this->payload($student, $class, $subject))
            ->assertRedirect(route('grades.index'));

        $this->assertDatabaseHas('grades', [
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'exam_name' => 'Midterm',
        ]);
    }

    public function test_student_must_be_enrolled_in_the_class(): void
    {
        $student = $this->makeStudent();
        $class = $this->makeClass();
        $subject = $this->makeSubject();

        ClassSubject::create([
            'school_class_id' => $class->id,
            'subject_id' => $subject->id,
        ]);

        $this->actingAs($this->makeUser('teacher'))
            ->post(route('grades.store'), $this->payload($student, $class, $subject))
            ->assertSessionHasErrors('student_id');

        $this->assertDatabaseCount('grades', 0);
    }

    public function test_subject_must_be_assigned_to_the_class(): void
    {
        $student = $this->makeStudent();
        $class = $this->makeClass();
        $subject = $this->makeSubject();

        Enrollment::create([
            'student_id' => $student->id,
            'school_class_id' => $class->id,
            'academic_year' => $class->academic_year,
            'enrollment_date' => '2026-12-01',
            'status' => 'Enrolled',
        ]);

        $this->actingAs($this->makeUser('teacher'))
            ->post(route('grades.store'), $this->payload($student, $class, $subject))
            ->assertSessionHasErrors('subject_id');

        $this->assertDatabaseCount('grades', 0);
    }

    public function test_score_cannot_exceed_max_score(): void
    {
        $student = $this->makeStudent();
        $class = $this->makeClass();
        $subject = $this->makeSubject();
        $this->enrollAndAssign($student, $class, $subject);

        $this->actingAs($this->makeUser('teacher'))
            ->post(route('grades.store'), $this->payload($student, $class, $subject, ['score' => 150]))
            ->assertSessionHasErrors('score');

        $this->assertDatabaseCount('grades', 0);
    }
}
