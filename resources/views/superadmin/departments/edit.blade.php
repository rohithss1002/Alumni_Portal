@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8">
    <h1 class="text-2xl font-bold mb-4">Edit Department</h1>

    <form method="POST" action="{{ route('superadmin.departments.update', $department->id) }}">
        @csrf
        @method('PUT')

       <div class="mb-4">
            <label>Institution</label>
            <select name="institution_id" class="border p-2 w-full">
                @foreach($institutions as $inst)
                    <option value="{{ $inst->id }}" {{ $department->institution_id == $inst->id ? 'selected' : '' }}>
                        {{ $inst->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label>Department Name</label>
            <input type="text" name="name" class="border p-2 w-full" value="{{ $department->name }}" />
        </div>

        <button class="px-4 py-2 bg-green-600 text-white rounded">Save</button>
    </form>
</div>
@endsection