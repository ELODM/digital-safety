@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="fw-bold mb-4">Add Task</h2>
    <form action="{{ route('tasks.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Task title *</label>
            <input type="text" name="title" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" rows="3" class="form-control"></textarea>
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="site_id" class="form-label">Related site *</label>
                <select name="site_id" class="form-select" required>
                    @foreach ($sites as $site)
                        <option value="{{ $site->id }}">{{ $site->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label for="start_date" class="form-label">Start date *</label>
                <input type="date" name="start_date" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
                <label for="project_id" class="form-label">Associated project</label>
                <!-- <select name="project_id" class="form-select">
                    @foreach ($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->name }}</option>
                    @endforeach
                </select> -->

                <select name="projet_id" required>
    <option value="">-- Select project --</option>
    @foreach ($projets as $projet)
        <option value="{{ $projet->id }}">{{ $projet->title }}</option>
    @endforeach
</select>

            </div>
            <div class="col-md-6 mb-3">
                <label for="due_date" class="form-label">Due date *</label>
                <input type="date" name="due_date" class="form-control" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="user_id" class="form-label">Responsible</label>
            <select name="user_id" class="form-select">
                @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="status" class="form-label">Initial status</label>
            <select name="status" class="form-select">
                <option>To do</option>
                <option>In Progress</option>
                <option>Completed</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="attachment" class="form-label">Attachment</label>
            <input type="file" name="attachment" class="form-control">
        </div>

        <div class="mb-3">
            <label for="observations" class="form-label">Observations</label>
            <textarea name="observations" class="form-control" rows="2"></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Create</button>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
