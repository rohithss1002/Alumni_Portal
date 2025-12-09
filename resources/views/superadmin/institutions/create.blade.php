@section('content')
<div class="container mx-auto mt-8">

    <h1 class="text-3x1 font-bold mb-6">Add Instituition</h1>
    
    <form method="POST" action="{{route('superadmin.institutions.store')}}">
        @csrf 

        <div class="mb-4">
            <label class="block mb-1">Institution Name</label>
            <input type="text" name="name" class="border rounded p-2 w-full">
        </div>

        <div class="mb-4">
            <label class="block mb-1">Subdomain</label>
            <input type="text" name="subdomain" class="border rounded p-2 w-full">
        </div>

        <button class="px-4 py-2 bg-blue-600 text-white rounded">Create</button>
    </form>
</div>
@endsection