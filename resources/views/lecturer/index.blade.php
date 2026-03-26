<x-app>

    <x-slot:title>{{ $title }}</x-slot>

    @session('success')
        <div class="alert alert-success">
            {{ $value }}
        </div>
    @endsession

    <a class="btn btn-primary mb-3" href="{{ route('lecturer.create') }}" role="button">Tambah</a>

    <ul class="list-group">
        @foreach ($lecturers as $lecturer)
            <li class="list-group-item">
                {{ $loop->iteration }}. {{ $lecturer->name }} &mdash; {{ $lecturer->department->name }}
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

</x-app>
