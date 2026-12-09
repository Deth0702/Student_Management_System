@extends('layouts.app')

@section('title', 'Assign Teacher')
@section('heading', 'Assign Teacher')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a> /
    <a href="{{ route('teacher-assignments.index') }}">Teacher Assignments</a> / Assign Teacher
@endsection

@section('content')

    <div class="card form-card">

        <h2 class="card-title"><i class="fas fa-user-tie"></i> Assign Teacher to Class &amp; Subject</h2>
        <div class="card-sub">Choose a teacher, a class, then one of the subjects taught in that class.</div>

        <form action="{{ route('teacher-assignments.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="teacher_id">Teacher *</label>
                <select name="teacher_id" id="teacher_id" required>
                    <option value="">-- Choose Teacher --</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}"
                            {{ old('teacher_id', $selectedTeacher) == $teacher->id ? 'selected' : '' }}>
                            {{ $teacher->first_name }} {{ $teacher->last_name }}
                            ({{ $teacher->teacher_id }})
                        </option>
                    @endforeach
                </select>
                @error('teacher_id') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="school_class_id">Class *</label>
                <select name="school_class_id" id="school_class_id" required>
                    <option value="">-- Choose Class --</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}"
                            {{ old('school_class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->class_name }} - {{ $class->grade_level }}
                            ({{ $class->academic_year }})
                        </option>
                    @endforeach
                </select>
                @error('school_class_id') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label for="subject_id">Subject *</label>
                <select name="subject_id" id="subject_id" required>
                    <option value="">-- Choose Subject --</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}"
                            {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                            {{ $subject->subject_code }} - {{ $subject->subject_name }}
                        </option>
                    @endforeach
                </select>
                <div class="hint" id="subject-hint">
                    Only subjects assigned to the selected class are shown.
                </div>
                @error('subject_id') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="form-actions">
                <a href="{{ route('teacher-assignments.index') }}" class="btn btn-cancel">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Assignment
                </button>
            </div>
        </form>
    </div>

@endsection

@push('scripts')
<script>
    // class id => array of subject ids that are taught in it
    const classSubjectMap = @json($classSubjectMap);

    const classSelect = document.getElementById('school_class_id');
    const subjectSelect = document.getElementById('subject_id');
    const hint = document.getElementById('subject-hint');

    function filterSubjects() {
        const allowed = (classSubjectMap[classSelect.value] || []).map(String);
        let visible = 0;

        Array.from(subjectSelect.options).forEach(function (option) {
            if (option.value === '') { return; }

            const show = allowed.includes(option.value);
            option.hidden = !show;
            option.disabled = !show;
            if (show) { visible++; }
        });

        const current = subjectSelect.selectedOptions[0];
        if (current && current.disabled) { subjectSelect.value = ''; }

        if (!classSelect.value) {
            hint.textContent = 'Only subjects assigned to the selected class are shown.';
        } else if (visible === 0) {
            hint.textContent = 'This class has no subjects yet. Assign subjects first in Class Subjects.';
        } else {
            hint.textContent = visible + ' subject(s) available for this class.';
        }
    }

    classSelect.addEventListener('change', filterSubjects);
    filterSubjects();
</script>
@endpush
