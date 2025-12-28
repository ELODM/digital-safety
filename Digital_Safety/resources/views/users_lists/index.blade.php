@extends('users_lists.layout')

@section('content')
<style>
    html, body {
        height: 100%;
    }
</style>

<div class="grid grid-cols-3 gap-0 h-full">
    {{-- Colonne gauche : liste des utilisateurs --}}
    <div class="bg-white border-r p-4 h-screen overflow-y-auto">
        <input type="text" placeholder="Search..." class="w-full mb-4 p-2 border rounded">
        @foreach ($users as $user)
            <a href="{{ route('users_lists.index', ['user_id' => $user->id]) }}"
               class="flex items-center space-x-2 p-2 mb-2 rounded
               {{ request('user_id') == $user->id ? 'bg-blue-500 text-white' : 'hover:bg-gray-100 text-gray-800' }}">
                <div class="w-8 h-8 rounded-full bg-yellow-300 text-center font-bold uppercase text-sm flex items-center justify-center">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <span class="font-semibold">{{ $user->name }}</span>
            </a>
        @endforeach
    </div>

    {{-- Colonne droite : détails des tâches --}}
    <div class="col-span-2 bg-white p-6 h-screen overflow-y-auto">
        @if ($selectedUser)
            <div class="flex items-center space-x-4 mb-6">
                <div class="w-14 h-14 bg-yellow-300 rounded-full text-center font-bold text-xl flex items-center justify-center uppercase">
                    {{ strtoupper(substr($selectedUser->name, 0, 1)) }}
                </div>
                <h2 class="text-2xl font-bold">{{ $selectedUser->name }}</h2>
            </div>

            <table class="w-full text-sm text-left">
                <thead class="text-gray-600 border-b">
                    <tr>
                        <th class="py-2">Task</th>
                        <th>Status</th>
                        <th>Due Date</th>
                        <th>Progress</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($selectedUser->assignedTasks as $task)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-2 font-medium">{{ $task->title }}</td>
                            <td>
                                <span class="px-2 py-1 text-xs font-semibold rounded
                                    {{ match($task->status) {
                                        'Completed' => 'bg-green-200 text-green-800',
                                        'In Progress' => 'bg-blue-200 text-blue-800',
                                        'To do' => 'bg-gray-200 text-gray-800',
                                        default => 'bg-gray-100 text-gray-700'
                                    } }}">
                                    {{ $task->status }}
                                </span>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($task->due_date)->translatedFormat('F j, Y') }}</td>
                            <td>
                                <div class="w-full bg-gray-200 rounded-full h-2.5">
                                    <div class="bg-blue-600 h-2.5 rounded-full" style="width: {{ $task->pivot->progress }}%"></div>
                                </div>
                                <small class="text-xs">{{ $task->pivot->progress }}%</small>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-gray-400 italic">Sélectionnez un utilisateur pour voir les détails.</p>
        @endif
    </div>
</div>
@endsection
