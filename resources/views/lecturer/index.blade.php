<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    @session('success')
        <div class="alert alert-success">
            {{ $value }}
        </div>
    @endsession

    <a class="btn btn-primary mb-3" href="{{ route('lecturer.create') }}" role="button">Tambah</a>

    <form action="">
        <div class="row g-3 mb-3">
            <div class="col-md-4">
                <input type="text" class="form-control" name="keyword"
                    placeholder="Cari nama dosen ..." value="{{ request('keyword') }}">
            </div>
            <div class="col-md-4">
                <select class="form-select" name="department_id">
                    <option value="">Semua Program Studi</option>
                    @foreach ($departments as $department)
                        <option value="{{ $department->id }}"
                            {{ request('department_id') == $department->id ? 'selected' : '' }}>
                            {{ $department->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-success">Cari</button>
            </div>
        </div>
    </form>

    <ul class="list-group">
        @foreach ($lecturers as $lecturer)
            <li class="list-group-item">
                {{ $lecturers->firstItem() + $loop->index }}. {{ $lecturer->name }} &mdash; {{ $lecturer->department->name }}
                <a class="btn btn-info btn-sm" href="{{ route('lecturer.show', $lecturer) }}" role="button">Detail</a>
                <a class="btn btn-warning btn-sm" href="{{ route('lecturer.edit', $lecturer) }}" role="button">Edit</a>
                <form action="{{ route('lecturer.destroy', $lecturer) }}" method="POST" class="d-inline">
                    @method('DELETE')
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                </form>
            </li>
        @endforeach
    </ul>

    {{ $lecturers->links() }}

</x-app>
