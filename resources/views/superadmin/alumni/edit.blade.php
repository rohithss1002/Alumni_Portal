@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8">

    <h1 class="text-2xl font-bold mb-6">Edit Alumni</h1>

    <form method="POST" action="{{ route('superadmin.alumni.update', $alumni->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1">Name</label>
            <input type="text" name="name" class="border rounded p-2 w-full" value="{{ $alumni->name }}">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Email</label>
            <input type="email" name="email" class="border rounded p-2 w-full" value="{{ $alumni->email }}">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Phone</label>
            <input type="text" name="phone" class="border rounded p-2 w-full" value="{{ $alumni->phone }}">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Batch</label>
            <input type="text" name="batch" class="border rounded p-2 w-full" value="{{ $alumni->batch }}">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Roll No</label>
            <input type="text" name="roll_no" class="border rounded p-2 w-full" value="{{ $alumni->roll_no }}">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Institution</label>
            <select name="institution_id" class="border rounded p-2 w-full">
                @foreach ($institutions as $inst)
                    <option value="{{ $inst->id }}" {{ $inst->id == $alumni->institution_id ? 'selected' : '' }}>
                        {{ $inst->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-1">Department</label>
            <select name="department_id" class="border rounded p-2 w-full">
                @foreach ($departments as $dept)
                    <option value="{{ $dept->id }}" {{ $dept->id == $alumni->department_id ? 'selected' : '' }}>
                        {{ $dept->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button class="px-4 py-2 bg-green-600 text-white rounded">Save Changes</button>

    </form>

</div>
@endsection
