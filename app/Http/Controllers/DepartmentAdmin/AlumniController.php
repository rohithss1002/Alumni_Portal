<?php

namespace App\Http\Controllers\DepartmentAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Alumni;
use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Notifications\AlumniAccountCreated;

class AlumniController extends Controller
{
    public function index()
    {
        $deptId = Auth::user()->department_id;
        $alumni = Alumni::where('department_id', $deptId)->paginate(20);
        return view('department_admin.alumni.index', compact('alumni'));
    }

    public function create()
    {
        return view('department_admin.alumni.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:alumni,email',
            'phone'=>'nullable',
            'batch'=>'nullable',
            'roll_no'=>'nullable',
        ]);

        $data['department_id'] = Auth::user()->department_id;
        $data['institution_id'] = Auth::user()->institution_id ?? null;
        $data['status'] = 'pending';

        Alumni::create($data);

        return redirect()->route('department_admin.alumni.index')->with('success','Alumni created.');
    }

    public function edit($id)
    {
        $alumni = Alumni::where('department_id', Auth::user()->department_id)->findOrFail($id);
        return view('department_admin.alumni.edit', compact('alumni'));
    }

    public function update(Request $request, $id)
    {
        $alumni = Alumni::where('department_id', Auth::user()->department_id)->findOrFail($id);
        $data = $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:alumni,email,'.$alumni->id,
            'phone'=>'nullable',
            'batch'=>'nullable',
            'roll_no'=>'nullable',
        ]);
        $alumni->update($data);
        return redirect()->route('department_admin.alumni.index')->with('success','Updated.');
    }

    public function destroy($id)
    {
        $alumni = Alumni::where('department_id', Auth::user()->department_id)->findOrFail($id);
        $alumni->delete();
        return back()->with('success','Deleted.');
    }

    public function approve($id)
    {
        $alumni = Alumni::where('department_id', Auth::user()->department_id)->findOrFail($id);

        // create user if not exists
        $user = User::where('email', $alumni->email)->first();
        if (!$user) {
            $tempPassword = Str::random(12);
            $user = User::create([
                'name' => $alumni->name,
                'email' => $alumni->email,
                'password' => Hash::make($tempPassword),
                'status' => 'active',
                'department_id' => Auth::user()->department_id,
                'institution_id' => Auth::user()->institution_id ?? null,
            ]);
            if (! $user->hasRole('alumnus')) {
                $user->assignRole('alumnus');
            }
            $user->notify(new AlumniAccountCreated($tempPassword));
        }

        $alumni->update(['status'=>'approved','user_id'=>$user->id]);

        return back()->with('success','Approved and account created.');
    }

    public function reject($id)
    {
        $alumni = Alumni::where('department_id', Auth::user()->department_id)->findOrFail($id);
        $alumni->update(['status'=>'rejected']);
        return back()->with('success','Rejected.');
    }
}
