<?php

namespace Tests\Concerns;

use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;

trait CreatesSchoolData
{
    private int $seq = 0;

    protected function makeUser(string $role): User
    {
        return User::factory()->create(['role' => $role]);
    }

    protected function makeStudent(array $overrides = []): Student
    {
        $n = ++$this->seq;

        return Student::create(array_merge([
            'student_id' => 'STU'.str_pad((string) $n, 4, '0', STR_PAD_LEFT),
            'first_name' => 'John',
            'last_name' => 'Doe'.$n,
            'gender' => 'Male',
            'status' => 'Active',
        ], $overrides));
    }

    protected function makeClass(array $overrides = []): SchoolClass
    {
        $n = ++$this->seq;

        return SchoolClass::create(array_merge([
            'class_name' => 'Class '.$n,
            'grade_level' => 'Grade 1',
            'academic_year' => '2026-2027',
            'max_students' => 30,
            'status' => 'Active',
        ], $overrides));
    }

    protected function makeSubject(array $overrides = []): Subject
    {
        $n = ++$this->seq;

        return Subject::create(array_merge([
            'subject_code' => 'SUB'.$n,
            'subject_name' => 'Subject '.$n,
            'credit_hours' => 3,
            'status' => 'Active',
        ], $overrides));
    }

    protected function makeTeacher(array $overrides = []): Teacher
    {
        $n = ++$this->seq;

        return Teacher::create(array_merge([
            'teacher_id' => 'TCH'.str_pad((string) $n, 4, '0', STR_PAD_LEFT),
            'first_name' => 'Jane',
            'last_name' => 'Smith'.$n,
            'gender' => 'Female',
            'status' => 'Active',
        ], $overrides));
    }
}
