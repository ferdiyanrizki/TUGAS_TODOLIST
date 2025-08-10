@extends('layouts.app')
@section('content')
<div class="container">
    <h1>PENGUMPULAN TUGAS MAHASISWA</h1>
    <a href="{{ route('todo.create') }}" class="btn btn-primary mb-3">Tambah Todo</a>
    <form method="GET" class="row mb-3 g-2">
        <div class="col-md-4">
            <input type="text" name="search" class="form-control" placeholder="Cari judul..." value="{{ request('search') }}">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-control">
                <option value="all" {{ request('status')=='all'?'selected':'' }}>Semua Status</option>
                <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
                <option value="in_progress" {{ request('status')=='in_progress'?'selected':'' }}>In Progress</option>
                <option value="done" {{ request('status')=='done'?'selected':'' }}>Done</option>
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-secondary w-100">Filter</button>
        </div>
    </form>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Judul</th>
                <th>Deskripsi</th>
                <th>Status</th>
                <th>Deadline</th>
                <th>File Tugas</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($todos as $todo)
            <tr @if($todo->due_date && $todo->status!='done' && $todo->due_date < date('Y-m-d')) style="background:#ffeaea" @endif>
                <td>{{ $todo->title }}</td>
                <td>{{ $todo->description }}</td>
                <td>
                    <form action="{{ route('todo.updatestatus', $todo) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('PUT')
                        <select name="status" onchange="this.form.submit()" class="form-select form-select-sm">
                            <option value="pending" {{ $todo->status=='pending'?'selected':'' }}>Pending</option>
                            <option value="in_progress" {{ $todo->status=='in_progress'?'selected':'' }}>In Progress</option>
                            <option value="done" {{ $todo->status=='done'?'selected':'' }}>Done</option>
                        </select>
                    </form>
                    <span class="badge bg-{{ $todo->status == 'done' ? 'success' : ($todo->status == 'in_progress' ? 'warning' : 'secondary') }}">{{ ucfirst(str_replace('_',' ',$todo->status)) }}</span>
                </td>
                <td>{{ $todo->due_date }}</td>
                <td>
                    @if($todo->file_path)
                        <a href="{{ asset('storage/' . $todo->file_path) }}" target="_blank">Download</a>
                    @else
                        -
                    @endif
                </td>
                <td>
                    <a href="{{ route('todo.show', $todo) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('todo.edit', $todo) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('todo.destroy', $todo) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center">Tidak ada todo</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
