<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Lecturer;
use Illuminate\Http\Request;

class LecturerController extends Controller
{
    public function index()
    {
        return view('lecturer.index', [
            'title'      => 'Lecturer',
            'departments' => Department::latest()->get(),
            'lecturers'  => Lecturer::latest()->get(),
        ]);
    }

    public function create()
    {
        return view('lecturer.create', [
            'title'      => 'Tambah Lecturer',
            'departments' => Department::latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'          => 'required|max:255',
            'department_id' => 'required|exists:departments,id',
        ], [
            'name.required'          => 'Nama tidak boleh kosong',
            'name.max'               => 'Nama tidak boleh lebih dari :max karakter',
            'department_id.required' => 'Program Studi tidak boleh kosong',
            'department_id.exists'   => 'Program Studi yang dipilih tidak valid',
        ]);

        Lecturer::create($validated);

        return to_route('lecturer.index')->withSuccess('Data berhasil ditambahkan');
    }

    public function show(Lecturer $lecturer)
    {
        return view('lecturer.show', [
            'title'    => 'Detail Lecturer',
            'lecturer' => $lecturer,
        ]);
    }

    public function edit(Lecturer $lecturer)
    {
        return view('lecturer.edit', [
            'title'      => 'Edit Lecturer',
            'departments' => Department::latest()->get(),
            'lecturer'   => $lecturer,
        ]);
    }

    public function update(Request $request, Lecturer $lecturer)
    {
        $validated = $request->validate([
            'name'          => 'required|max:255',
            'department_id' => 'required|exists:departments,id',
        ], [
            'name.required'          => 'Nama tidak boleh kosong',
            'name.max'               => 'Nama tidak boleh lebih dari :max karakter',
            'department_id.required' => 'Program Studi tidak boleh kosong',
            'department_id.exists'   => 'Program Studi yang dipilih tidak valid',
        ]);

        $lecturer->update($validated);

        return to_route('lecturer.index')->withSuccess('Data berhasil diubah');
    }

    public function destroy(Lecturer $lecturer)
    {
        $lecturer->delete();

        return to_route('lecturer.index')->withSuccess('Data berhasil dihapus');
    }
}
