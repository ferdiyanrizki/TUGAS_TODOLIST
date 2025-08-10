@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Edit Todo</h1>
    <form action="{{ route('todo.update', $todo) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="title" class="form-control" value="{{ $todo->title }}" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control">{{ $todo->description }}</textarea>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="pending" {{ $todo->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="in_progress" {{ $todo->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="done" {{ $todo->status == 'done' ? 'selected' : '' }}>Done</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Deadline</label>
            <input type="date" name="due_date" class="form-control" value="{{ $todo->due_date }}">
        </div>
        <div class="mb-3">
            <label>File Tugas (opsional)</label>
            @if($todo->file_path)
                <p><a href="{{ asset('storage/' . $todo->file_path) }}" target="_blank">Download File Lama</a></p>
            @endif
            <input type="file" name="file" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('todo.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
