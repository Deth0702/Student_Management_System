<?php

namespace Tests\Feature;

use App\Models\ClassSubject;
use App\Models\TeacherAssignment;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\CreatesSchoolData;
use Tests\TestCase;

class StudentAndAssignmentTest extends TestCase
{
    use RefreshDatabase, CreatesSchoolData;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_graduated_at_is_set_when_status_becomes_graduated(): void
    {
        $student = $this->makeStudent();

        $this->actingAs($this->makeUser('admin'))
            ->put(route('students.update', $student), [
                'student_id' => $student->student_id,
                'first_name' => $student->first_name,
                'last_name' => $student->last_name,
                'gender' => 'Male',
                'status' => 'Graduated',
            ])
            ->assertRedirect(route('students.index'));

        $this->assertNotNull($student->fresh()->graduated_at);
    }

    public function test_teacher_can_be_assigned_to_a_class_subject(): void
    {
        $teacher = $this->makeTeacher();
        $class = $this->makeClass();
        $subject = $this->makeSubject();

        ClassSubject::create([
            'school_class_id' => $class->id,
            'subject_id' => $subject->id,
        ]);

        $this->actingAs($this->makeUser('admin'))
            ->post(route('teacher-assignments.store'), [
                'teacher_id' => $teacher->id,
                'school_class_id' => $class->id,
                'subject_id' => $subject->id,
            ])
            ->assertRedirect(route('teacher-assignments.index'));

        $this->assertDatabaseHas('teacher_assignments', [
            'teacher_id' => $teacher->id,
            'school_class_id' => $class->id,
            'subject_id' => $subject->id,
        ]);
    }

    public function test_subject_must_belong_to_the_class_and_duplicates_are_blocked(): void
    {
        $teacher = $this->makeTeacher();
        $class = $this->makeClass();
        $subject = $this->makeSubject();
        $admin = $this->makeUser('admin');

        $data = [
            'teacher_id' => $teacher->id,
            'school_class_id' => $class->id,
            'subject_id' => $subject->id,
        ];

        // Subject not assigned to the class yet
        $this->actingAs($admin)
            ->post(route('teacher-assignments.store'), $data)
            ->assertSessionHas('error');

        $this->assertDatabaseCount('teacher_assignments', 0);

        // Now it is assigned, first save works, second is a duplicate
        ClassSubject::create([
            'school_class_id' => $class->id,
            'subject_id' => $subject->id,
        ]);

        $this->actingAs($admin)->post(route('teacher-assignments.store'), $data);
        $this->actingAs($admin)
            ->post(route('teacher-assignments.store'), $data)
            ->assertSessionHas('error');

        $this->assertSame(1, TeacherAssignment::count());
    }

    public function test_deleted_class_names_cannot_be_duplicated_silently(): void
    {
        $class = $this->makeClass(['class_name' => 'Math A']);
        $class->delete(); // soft delete

        $this->actingAs($this->makeUser('admin'))
            ->post(route('classes.store'), [
                'class_name' => 'Math A',
                'grade_level' => 'Grade 1',
                'academic_year' => '2026-2027',
                'max_students' => 20,
                'status' => 'Active',
            ])
            ->assertSessionHasErrors('class_name'); // validation error, not a 500
    }
}
