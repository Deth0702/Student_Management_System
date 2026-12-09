@extends('layouts.app')

@section('title', 'Teacher Assignments')
@section('heading', 'Teacher Assignments')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a> / Teacher Assignments
@endsection

@section('content')

    <div class="stats">
        <div class="stat">
            <div class="label">Total Assignments</div>
            <div class="value">{{ $totalAssignments }}</div>
        </div>
    </div>

    <div class="card">
        <div class="page-head">
            <div>
                <h2 class="card-title">Assignments</h2>
                <div class="card-sub" style="margin-bottom:0;">Which teacher teaches which subject in which class.</div>
            </div>

            <a href="{{ route('teacher-assignments.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Assign Teacher
            </a>
        </div>

        <form action="{{ route('teacher-assignments.index') }}" method="GET" class="filters" style="margin-bottom:20px;">
            <div class="field">
                <label for="teacher_id">Teacher</label>
                <select name="teacher_id" id="teacher_id">
                    <option value="">All teachers</option>
                    @foreach($teachers as $teacher)
                        <option value="{{ $teacher->id }}" {{ request('teacher_id') == $teacher->id ? 'selected' : '' }}>
                            {{ $teacher->first_name }} {{ $teacher->last_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="school_class_id">Class</label>
                <select name="school_class_id" id="school_class_id">
                    <option value="">All classes</option>
                    @foreach($classes as $class)
                        <option value="{{ $class->id }}" {{ request('school_class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->class_name }} ({{ $class->academic_year }})
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Filter</button>
            <a href="{{ route('teacher-assignments.index') }}" class="btn btn-cancel">Reset</a>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Teacher</th>
                        <th>Class</th>
                        <th>Subject</th>
                        <th style="width:110px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assignments as $assignment)
                        <tr>
                            <td>{{ $assignments->firstItem() + $loop->index }}</td>
                            <td>
                                {{ $assignment->teacher->first_name ?? 'N/A' }}
                                {{ $assignment->teacher->last_name ?? '' }}
                                @if($assignment->teacher && $assignment->teacher->trashed())
                                    <span class="badge badge-gray">deleted</span>
                                @endif
                            </td>
                            <td>
                                {{ $assignment->schoolClass->class_name ?? 'N/A' }}
                                <span style="color:#94a3b8;">({{ $assignment->schoolClass->academic_year ?? '-' }})</span>
                            </td>
                            <td>
                                <span class="badge">
                                    {{ $assignment->subject->subject_code ?? '' }}
                                </span>
                                {{ $assignment->subject->subject_name ?? 'N/A' }}
                            </td>
                            <td>
                                <form action="{{ route('teacher-assignments.destroy', $assignment) }}"
                                      method="POST"
                                      onsubmit="return confirm('Remove this assignment?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-trash"></i> Remove
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">No teacher assignments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $assignments->links() }}
        </div>
    </div>

@endsection
