@extends('projets.layout')

@section('content')
<div class="bg-white p-4 rounded shadow-md text-sm">
        <div class="flex justify-between items-center mb-3">
            <h2 class="text-lg font-semibold">New Project</h2>
            <span class="text-xs bg-gray-200 px-2 py-1 rounded-full">GLOBAL REPORT</span>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-2 rounded mb-3">
                <ul class="list-disc list-inside text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('projets.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <input name="title" placeholder="Enter project title" class="w-full mb-2 px-3 py-2 border rounded" required>
            <input name="start_date" type="date" class="w-full mb-2 px-3 py-2 border rounded" required>

            <select name="site_id" class="w-full mb-2 px-3 py-2 border rounded" required>
                <option value="">Select Site</option>
                @foreach ($sites as $site)
                    <option value="{{ $site->id }}">{{ $site->name }}</option>
                @endforeach
            </select>

         <select name="emergency_id" class="form-control">
    <option value="">-- Lier à une urgence --</option>
    @foreach ($emergencies as $emergency)
        <option value="{{ $emergency->id }}">{{ $emergency->type }} - {{ $emergency->date_time }}</option>
    @endforeach
</select>



            <select name="status" class="w-full mb-2 px-3 py-2 border rounded">
                <option value="Planned">Planned</option>
                <option value="Ongoing">Ongoing</option>
                <option value="Completed">Completed</option>
            </select>

            <select name="responsible_id" class="w-full mb-2 px-3 py-2 border rounded" required>
                <option value="" disabled selected>Select performer</option>
                @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>

            <textarea name="description" rows="3" placeholder="Enter objective"
                      class="w-full mb-2 px-3 py-2 border rounded"></textarea>

            <label class="block mb-1 text-sm font-medium text-gray-700">Documents</label>
            <input type="file" name="document" class="w-full mb-2">
            <p class="text-xs text-gray-400 mb-3">Drag and drop file via browser</p>

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white w-full py-2 rounded">
                Create
            </button>
        </form>
    </div>



@endsection
