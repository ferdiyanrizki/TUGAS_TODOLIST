@extends('layouts.app')
@section('content')
<div class="container">
    <h1>Tambah Todo</h1>
    <form action="{{ route('todo.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="title" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Deskripsi</label>
            <textarea name="description" class="form-control"></textarea>
        </div>
        <div class="mb-3">
            <label>Status</label>
            <select name="status" class="form-control" required>
                <option value="pending">Pending</option>
                <option value="in_progress">In Progress</option>
                <option value="done">Done</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Deadline</label>
            <input type="date" name="due_date" class="form-control">
        </div>
        <div class="mb-3">
            <label>File Tugas (opsional)</label>
            <input type="file" name="file" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('todo.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
