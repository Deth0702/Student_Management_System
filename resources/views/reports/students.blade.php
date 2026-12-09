@extends('layouts.app')

@section('title', 'Student Reports')
@section('heading', 'Student Reports')
@section('breadcrumb')
    <a href="{{ route('dashboard') }}">Dashboard</a> / Student Reports
@endsection

@section('content')

    <div class="card no-print">
        <form action="{{ route('reports.students') }}" method="GET" class="filters">
            <div class="field">
                <label for="from">Enrollment From</label>
                <input type="date" id="from" name="from" value="{{ $from }}">
            </div>

            <div class="field">
                <label for="to">Enrollment To</label>
                <input type="date" id="to" name="to" value="{{ $to }}">
            </div>

            <button type="submit" class="btn btn-primary"><i class="fas fa-filter"></i> Apply Filter</button>
            <a href="{{ route('reports.students') }}" class="btn btn-cancel">Reset</a>
            <button type="button" class="btn btn-cancel" onclick="window.print()">
                <i class="fas fa-print"></i> Print
            </button>
        </form>

        @error('from') <div class="error">{{ $message }}</div> @enderror
        @error('to') <div class="error">{{ $message }}</div> @enderror
    </div>

    <div class="stats">
        <div class="stat">
            <div class="label">Total Students</div>
            <div class="value">{{ $totalStudents }}</div>
        </div>
        <div class="stat">
            <div class="label">Total Enrollments</div>
            <div class="value">{{ $totalEnrollments }}</div>
        </div>
        <div class="stat">
            <div class="label">Active Enrollments</div>
            <div class="value">{{ $activeEnrollments }}</div>
        </div>
        <div class="stat">
            <div class="label">Completed Enrollments</div>
            <div class="value">{{ $completedEnrollments }}</div>
        </div>
    </div>

    <div class="grid-2">

        <div class="card">
            <h2 class="card-title">Students by Status</h2>
            <div class="card-sub">All students (not affected by the date filter)</div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Status</th><th>Total</th></tr>
                    </thead>
                    <tbody>
                        @forelse($studentsByStatus as $row)
                            <tr>
                                <td>
                                    <span class="badge {{ $row->status === 'Active' ? 'badge-green' : ($row->status === 'Inactive' ? 'badge-gray' : '') }}">
                                        {{ $row->status }}
                                    </span>
                                </td>
                                <td>{{ $row->total }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="empty">No data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card">
            <h2 class="card-title">Students by Gender</h2>
            <div class="card-sub">All students (not affected by the date filter)</div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Gender</th><th>Total</th></tr>
                    </thead>
                    <tbody>
                        @forelse($studentsByGender as $row)
                            <tr>
                                <td>{{ $row->gender }}</td>
                                <td>{{ $row->total }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="2" class="empty">No data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <div class="card">
        <h2 class="card-title">Enrolled Students per Class</h2>
        <div class="card-sub">Only enrollments with status "Enrolled"{{ ($from || $to) ? ' within the selected dates' : '' }}.</div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Class</th>
                        <th>Academic Year</th>
                        <th>Capacity</th>
                        <th>Enrolled</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($studentsByClass as $row)
                        <tr>
                            <td>{{ $row->schoolClass->class_name ?? 'N/A' }}</td>
                            <td>{{ $row->schoolClass->academic_year ?? '-' }}</td>
                            <td>{{ $row->schoolClass->max_students ?? '-' }}</td>
                            <td><strong>{{ $row->total }}</strong></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="empty">No enrollments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card">
        <h2 class="card-title">Recent Enrollments</h2>
        <div class="card-sub">Newest enrollments first</div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Student ID</th>
                        <th>Student</th>
                        <th>Class</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentEnrollments as $enrollment)
                        <tr>
                            <td>{{ $enrollment->student->student_id ?? 'N/A' }}</td>
                            <td>
                                {{ $enrollment->student->first_name ?? 'Deleted student' }}
                                {{ $enrollment->student->last_name ?? '' }}
                            </td>
                            <td>{{ $enrollment->schoolClass->class_name ?? 'N/A' }}</td>
                            <td>{{ $enrollment->enrollment_date ? $enrollment->enrollment_date->format('d M Y') : '-' }}</td>
                            <td>
                                <span class="badge {{ $enrollment->status === 'Enrolled' ? 'badge-green' : ($enrollment->status === 'Cancelled' ? 'badge-red' : 'badge-gray') }}">
                                    {{ $enrollment->status }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="empty">No enrollments found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination-wrap">
            {{ $recentEnrollments->links() }}
        </div>
    </div>

@endsection
