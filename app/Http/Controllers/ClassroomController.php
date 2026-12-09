<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassroomController extends Controller
{
    public function index(Request $request)
    {
        $classrooms = Classroom::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('room_number', 'like', "%{$search}%")
                        ->orWhere('room_name', 'like', "%{$search}%")
                        ->orWhere('building', 'like', "%{$search}%");
                });
            })
            ->when($request->status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalClassrooms = Classroom::count();
        $availableClassrooms = Classroom::where('status', 'Available')->count();
        $occupiedClassrooms = Classroom::where('status', 'Occupied')->count();
        $maintenanceClassrooms = Classroom::where('status', 'Maintenance')->count();

        return view('classrooms.index', compact(
            'classrooms',
            'totalClassrooms',
            'availableClassrooms',
            'occupiedClassrooms',
            'maintenanceClassrooms'
        ));
    }

    public function create()
    {
        return view('classrooms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'room_number' => 'required|string|max:50|unique:classrooms,room_number',
            'room_name' => 'nullable|string|max:255',
            'capacity' => 'required|integer|min:1',
            'building' => 'nullable|string|max:255',
            'floor' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'status' => ['required', Rule::in(['Available', 'Occupied', 'Maintenance'])],
        ]);

        Classroom::create($validated);

        return redirect()->route('classrooms.index')
            ->with('success', 'Classroom created successfully.');
    }

    public function show(Classroom $classroom)
    {
        $classroom->load('schoolClasses');

        return view('classrooms.show', compact('classroom'));
    }

    public function edit(Classroom $classroom)
    {
        return view('classrooms.edit', compact('classroom'));
    }

    public function update(Request $request, Classroom $classroom)
    {
        $validated = $request->validate([
            'room_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('classrooms', 'room_number')->ignore($classroom->id),
            ],
            'room_name' => 'nullable|string|max:255',
            'capacity' => 'required|integer|min:1',
            'building' => 'nullable|string|max:255',
            'floor' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'status' => ['required', Rule::in(['Available', 'Occupied', 'Maintenance'])],
        ]);

        $classroom->update($validated);

        return redirect()->route('classrooms.index')
            ->with('success', 'Classroom updated successfully.');
    }

    public function destroy(Classroom $classroom)
    {
        if ($classroom->schoolClasses()->exists()) {
            return redirect()->route('classrooms.index')
                ->with('error', 'This classroom is assigned to a class and cannot be deleted.');
        }

        $classroom->delete();

        return redirect()->route('classrooms.index')
            ->with('success', 'Classroom deleted successfully.');
    }
}
