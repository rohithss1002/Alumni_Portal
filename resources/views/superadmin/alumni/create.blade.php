@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8">
    <h1 class="text-2xl font-bold mb-6">Add Alumni</h1>

    <form method="POST" action="{{ route('superadmin.alumni.store') }}">
        @csrf

        <div class="mb-4">
            <label class="block mb-1">Name</label>
            <input type="text" name="name" class="border rounded p-2 w-full" value="{{ old('name') }}">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Email</label>
            <input type="email" name="email" class="border rounded p-2 w-full" value="{{ old('email') }}">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Phone</label>
            <input type="text" name="phone" class="border rounded p-2 w-full" value="{{ old('phone') }}">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Batch</label>
            <input type="text" name="batch" class="border rounded p-2 w-full" value="{{ old('batch') }}">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Roll No</label>
            <input type="text" name="roll_no" class="border rounded p-2 w-full" value="{{ old('roll_no') }}">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Institution</label>
            <select name="institution_id" class="border rounded p-2 w-full">
                @foreach ($institutions as $institution)
                    <option value="{{ $institution->id }}">{{ $institution->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Department</label>
            <select name="department_id" class="border rounded p-2 w-full">
                <option value="">-- Select --</option>
                @foreach ($departments as $dept)
                    <option value="{{ $dept->id }}">{{ $dept->name }}</option>
                @endforeach
            </select>
        </div>

        <button class="px-4 py-2 bg-blue-600 text-white rounded">Add Alumni</button>

    </form>
</div>
@endsection
