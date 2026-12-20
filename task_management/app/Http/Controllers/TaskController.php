<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::orderBy('id', 'asc')->get();

        return view('index', compact('tasks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
        ], [
            'name.required' => 'Nama tugas tidak boleh kosong.',
            'name.max' => 'Nama tugas maksimal 255 karakter.',
            'description.required' => 'Deskripsi tugas tidak boleh kosong.',
        ]);

        Task::create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'status' => 'pending',
        ]);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $task = Task::findOrFail($id);

        return view('edit', compact('task'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'status' => ['required', 'in:pending,completed'],
        ], [
            'name.required' => 'Nama tugas tidak boleh kosong.',
            'name.max' => 'Nama tugas maksimal 255 karakter.',
            'description.required' => 'Deskripsi tugas tidak boleh kosong.',
            'status.required' => 'Status tugas harus dipilih.',
            'status.in' => 'Status tugas harus pending atau completed.',
        ]);

        $task = Task::findOrFail($id);
        $task->update($validated);

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil diperbarui.');
    }

    public function delete($id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Tugas berhasil dihapus.');
    }
}
