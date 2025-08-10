<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TodoController extends Controller
{
    public function show(Todo $todo)
    {
        return view('todo.show', compact('todo'));
    }

    public function updateStatus(Request $request, Todo $todo)
    {
        $todo->status = $request->status;
        $todo->save();
        return redirect()->route('todo.index')->with('success', 'Status berhasil diubah');
    }

    public function removeFile(Todo $todo)
    {
        if ($todo->file_path) {
            Storage::disk('public')->delete($todo->file_path);
            $todo->file_path = null;
            $todo->save();
        }
        return back()->with('success', 'File tugas berhasil dihapus');
    }
    public function index(Request $request)
    {
        $query = Todo::query();
        if ($request->filled('search')) {
            $query->where('title', 'like', '%'.$request->search.'%');
        }
        if ($request->filled('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        $todos = $query->orderBy('due_date')->get();
        return view('todo.index', compact('todos'));
    }

    public function create()
    {
        return view('todo.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'status' => 'required',
            'due_date' => 'nullable|date',
            'file' => 'nullable|file|max:2048',
        ]);

        $data = $request->only(['title', 'description', 'status', 'due_date']);
        if ($request->hasFile('file')) {
            $data['file_path'] = $request->file('file')->store('tugas', 'public');
        }
        Todo::create($data);
        return redirect()->route('todo.index')->with('success', 'Todo berhasil ditambahkan');
    }

    public function edit(Todo $todo)
    {
        return view('todo.edit', compact('todo'));
    }

    public function update(Request $request, Todo $todo)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'nullable',
            'status' => 'required',
            'due_date' => 'nullable|date',
            'file' => 'nullable|file|max:2048',
        ]);
        $data = $request->only(['title', 'description', 'status', 'due_date']);
        if ($request->hasFile('file')) {
            if ($todo->file_path) {
                Storage::disk('public')->delete($todo->file_path);
            }
            $data['file_path'] = $request->file('file')->store('tugas', 'public');
        }
        $todo->update($data);
        return redirect()->route('todo.index')->with('success', 'Todo berhasil diupdate');
    }

    public function destroy(Todo $todo)
    {
        if ($todo->file_path) {
            Storage::disk('public')->delete($todo->file_path);
        }
        $todo->delete();
        return redirect()->route('todo.index')->with('success', 'Todo berhasil dihapus');
    }
}
