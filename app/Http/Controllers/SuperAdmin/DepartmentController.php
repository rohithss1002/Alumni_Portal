<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Institution;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with('institution')->paginate(10);

        return view('superadmin.departments.index', compact('departments'));
    }

    public function create()
    {
        $institutions = Institution::all();
        return view('superadmin.departments.create', compact('institutions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'name' => 'required|string|max:255'
        ]);

        Department::create([
            'institution_id' => $request->institution_id,
            'name' => $request->name,
        ]);

        return redirect()->route('superadmin.departments.index')->with('success', 'Department created successfully.');
    }

    public function edit(Department $department)
    {
        $institutions = Institution::all();
        return view('superadmin.departments.edit', compact('department', 'institutions'));
    }

    public function update(Request $request, Department $department)
    {
        $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'name' => 'required|string|max:255'
        ]);

        $department->update($request->only('institution_id', 'name'));

        return redirect()->route('superadmin.departments.index')->with('success', 'Department updated.');
    }

    public function destroy(Department $department)
    {
        $department->delete();

        return back()->with('success', 'Department deleted.');
    }
}
