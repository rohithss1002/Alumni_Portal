@extends('layouts.app')

@section('title', 'Super Admin Dashboard')

@section('content')
<div class="container mx-auto p-6">
    <h1 class="text-2xl font-bold mb-4">Super Admin Dashboard</h1>

    <div class="grid grid-cols-3 gap-4 mb-6">
        <div class="p-4 bg-white shadow rounded">
            <h3 class="font-semibold">Institutions</h3>
            <p class="text-3xl">{{ \App\Models\Institution::count() }}</p>
        </div>
        <div class="p-4 bg-white shadow rounded">
            <h3 class="font-semibold">Departments</h3>
            <p class="text-3xl">{{ \App\Models\Department::count() }}</p>
        </div>
        <div class="p-4 bg-white shadow rounded">
            <h3 class="font-semibold">Alumni</h3>
            <p class="text-3xl">{{ \App\Models\Alumni::count() }}</p>
        </div>
    </div>

    <h2 class="text-xl font-semibold mb-2">Recent alumni</h2>
    <ul>
        @foreach(\App\Models\Alumni::latest()->limit(8)->get() as $a)
            <li>{{ $a->name }} — {{ $a->email }} — <small>{{ $a->status }}</small></li>
        @endforeach
    </ul>
</div>
@endsection
