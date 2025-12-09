<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use Illuminate\Http\Request;

class InstitutionController extends Controller
{
    public function index(){
        $institutions= Institution::all();
        return view('superadmin.institutions.index', compact('institutions'));
    }

    public function create(){
        return view('superadmin.institutions.create');
    }

    public function store(Request $request){
        $request->validate([
            'name' => 'required',
            'subdomain' => 'required|unique:institutions,subdomain',
        ]);

        Institution::create([
            'name' => $request->name,
            'subdomain' => $request->subdomain,
            'logo_path' => null,
            'branding' => json_encode([
                'primary' => '#0d6efd',
                'accent' => '#6610f2'
            ]),
        ]);

        return redirect()->route('subdomain.institutions.index')->with('success', 'Institution created successfully.');
    }

    public function edit($id){
        $institution = Institution::findOrFail($id);
        return view('superadmin.institutions.edit', compact('instituiton'));
    }

    public function update(Request $request, $id){
        $instituiton = Institution::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'subdomain' => 'required|nique:institutions,sundomain,$id',
        ]);

        $instituiton->update([
            'name' => $request->name,
            'subdomain' => $request->subdomain,
        ]);

        return redirect()->route('superdomain.institutions.index')->with('success', 'Institution updated.');
    }

    public function destroy($id){
        Institution::findOrFail($id)->delete();
        return redirect()->route('superadmin.institutions.index')->with('success', 'Institution deleted.');
    }
}
