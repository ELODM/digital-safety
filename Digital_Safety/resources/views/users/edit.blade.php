@extends('users.layout')

@section('content')
<div class="w-full p-6">
    <div class="flex justify-between items-center mb-4">
        <a href="{{ route('users.index') }}"
           class="text-blue-600 hover:underline text-sm font-medium">
            ← Back
        </a>
        <h2 class="text-xl font-semibold text-center w-full">Edit User</h2>
        <div class="w-20"></div> <!-- Spacer to balance layout -->
    </div>

    <form action="{{ route('users.update', $user) }}" method="POST"
          class="bg-white p-6 rounded shadow-md grid grid-cols-2 gap-4 text-sm">
        @csrf
        @method('PUT')

        <!-- Name -->
        <div>
            <label class="block font-medium text-gray-700">Name</label>
            <input name="name" value="{{ $user->name }}" required
                   class="mt-1 w-full border border-gray-300 rounded-md p-2" />
        </div>

        <!-- Email -->
        <div>
            <label class="block font-medium text-gray-700">Email</label>
            <input name="email" type="email" value="{{ $user->email }}" required
                   class="mt-1 w-full border border-gray-300 rounded-md p-2" />
        </div>

        <!-- Department -->
        <div>
            <label class="block font-medium text-gray-700">Department/Unit</label>
            <select name="department" class="mt-1 w-full border border-gray-300 rounded-md p-2">
                <option value="Production" {{ $user->department === 'Production' ? 'selected' : '' }}>Production</option>
                <option value="IT" {{ $user->department === 'IT' ? 'selected' : '' }}>IT</option>
                <option value="HSE" {{ $user->department === 'HSE' ? 'selected' : '' }}>HSE</option>
            </select>
        </div>

        <!-- Status -->
        <div>
            <label class="block font-medium text-gray-700">Status</label>
            <select name="status" class="mt-1 w-full border border-gray-300 rounded-md p-2">
                <option value="Active" {{ $user->status === 'Active' ? 'selected' : '' }}>Active</option>
                <option value="Inactive" {{ $user->status === 'Inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <!-- Role -->
        <div>
            <label class="block font-medium text-gray-700">Role</label>
            <select name="role" class="mt-1 w-full border border-gray-300 rounded-md p-2">
                <option value="U" {{ $user->role === 'U' ? 'selected' : '' }}>User</option>
                <option value="A" {{ $user->role === 'A' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>

        <!-- Account Status -->
        <div>
            <label class="block font-medium text-gray-700">Account Status</label>
            <select name="account_status" class="mt-1 w-full border border-gray-300 rounded-md p-2">
                <option value="Enabled" {{ $user->account_status === 'Enabled' ? 'selected' : '' }}>Enabled</option>
                <option value="Disabled" {{ $user->account_status === 'Disabled' ? 'selected' : '' }}>Disabled</option>
            </select>
        </div>

        <!-- Submit -->
        <div class="col-span-2 mt-4 flex justify-center">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded shadow text-sm font-medium">
                Update
            </button>
        </div>
    </form>
</div>
@endsection
