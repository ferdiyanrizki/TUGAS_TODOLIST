@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Detail Todo</h1>
    <div class="card">
        <div class="card-body">
            <h3>{{ $todo->title }}</h3>
            <p><strong>Deskripsi:</strong> {{ $todo->description }}</p>
            <p><strong>Status:</strong> <span class="badge bg-{{ $todo->status == 'done' ? 'success' : ($todo->status == 'in_progress' ? 'warning' : 'secondary') }}">{{ ucfirst(str_replace('_',' ',$todo->status)) }}</span></p>
            <p><strong>Deadline:</strong> {{ $todo->due_date }}</p>
            <p><strong>File Tugas:</strong> 
                @if($todo->file_path)
                    <a href="{{ asset('storage/' . $todo->file_path) }}" target="_blank">Download</a>
                    <form action="{{ route('todo.removefile', $todo) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('PUT')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Hapus file tugas?')">Hapus File</button>
                    </form>
                @else
                    -
                @endif
            </p>
            <a href="{{ route('todo.edit', $todo) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('todo.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
