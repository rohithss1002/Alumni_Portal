<?php

namespace App\Http\Controllers\DepartmentAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\Alumni;
use App\Models\Event;
use App\Models\Story;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $deptId = $user->department_id;

        $counts = [
            'alumni'  => Alumni::where('department_id', $deptId)->count(),
            'events'  => Event::where('department_id', $deptId)->count(),
            'stories' => Story::where('department_id', $deptId)->count(),
        ];

        $recentAlumni = Alumni::where('department_id', $deptId)->latest()->limit(8)->get();

        return view('department_admin.dashboard', compact('counts','recentAlumni'));
    }
}
