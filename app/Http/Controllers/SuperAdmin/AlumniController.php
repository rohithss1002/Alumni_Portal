<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alumni;
use App\Models\Department;
use App\Models\Institution;
use App\Models\User;
use App\Notifications\AlumniAccountCreated;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;


class AlumniController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Super admin should see all alumni across institutions
        $alumni = Alumni::with(['department', 'institution'])->paginate(20);

        return view('superadmin.alumni.index', compact('alumni'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Provide the view with institutions and departments lists
        $institutions = Institution::all();
        $departments = Department::all();

        return view('superadmin.alumni.create', compact('institutions', 'departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'department_id'  => 'nullable|exists:departments,id',
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:alumni,email',
            'phone'          => 'nullable|string|max:50',
            'batch'          => 'nullable|string|max:50',
            'roll_no'        => 'nullable|string|max:100',
            'status'         => 'nullable|in:pending,approved,rejected',
        ]);

        Alumni::create($data);

        return redirect()->route('superadmin.alumni.index')->with('success', 'Alumni added successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $alumni = Alumni::findOrFail($id);
        $institutions = Institution::all();
        $departments = Department::all();

        return view('superadmin.alumni.edit', compact('alumni', 'institutions', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $alumni = Alumni::findOrFail($id);

        $data = $request->validate([
            'institution_id' => 'required|exists:institutions,id',
            'department_id'  => 'nullable|exists:departments,id',
            'name'           => 'required|string|max:255',
            'email'          => 'required|email|unique:alumni,email,' . $alumni->id,
            'phone'          => 'nullable|string|max:50',
            'batch'          => 'nullable|string|max:50',
            'roll_no'        => 'nullable|string|max:100',
            'status'         => 'nullable|in:pending,approved,rejected',
        ]);

        $alumni->update($data);

        return redirect()->route('superadmin.alumni.index')->with('success', 'Alumni updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $alumni = Alumni::findOrFail($id);
        $alumni->delete();

        return redirect()->route('superadmin.alumni.index')->with('success', 'Alumni deleted.');
    }

    public function approve($id)
    {
      $alumni = \App\Models\Alumni::findOrFail($id);

    
    $user = User::where('email', $alumni->email)->first();

    if (! $user) {
        $tempPassword = Str::random(12);

        $user = User::create([
            'name' => $alumni->name,
            'email' => $alumni->email,
            'password' => Hash::make($tempPassword),
            'status' => 'active',
        ]);

      
        if (! $user->hasRole('alumnus')) {
            $user->assignRole('alumnus');
        }

        $user->notify(new AlumniAccountCreated($tempPassword));
    }

    
    $alumni->update([
        'status' => 'approved',
        'user_id' => $user->id,
    ]);

    return redirect()->route('superadmin.alumni.index')->with('success', 'Alumni approved and account created.');


    }

    public function reject($id)
    {
        $alumni = \App\Models\Alumni::findOrFail($id);
        $alumni->update(['status' => 'rejected']);

        return redirect()->route('superadmin.alumni.index')
            ->with('success', 'Alumni rejected.');
    }

    public function show($id)
    {
        $alumni = Alumni::with(['department','institution'])->findOrFail($id);
        return view('superadmin.alumni.show', compact('alumni'));
    }


}
