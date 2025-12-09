@extends('layouts.app')

@section('content')
<div class="container mx-auto mt-8">

    <h1 class="text-3xl font-bold mb-6">Edit Institution</h1>

    <form method="POST" action="{{ route('superadmin.institutions.update', $institution->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-1">Institution Name</label>
            <input type="text" name="name" class="border rounded p-2 w-full" value="{{ $institution->name }}">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Subdomain</label>
            <input type="text" name="subdomain" class="border rounded p-2 w-full" value="{{ $institution->subdomain }}">
        </div>

        <button class="px-4 py-2 bg-green-600 text-white rounded">Save</button>

    </form>

</div>
@endsection
