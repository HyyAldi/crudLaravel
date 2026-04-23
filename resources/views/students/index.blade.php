@extends('layouts.app')

@section('content')
    <h1 class="text-center fw-bold" >Data Student</h1>
    <div class="d-flex justify-content-center mb-5">
        <a href="{{ route('students.create') }}" class="btn btn-secondary ">Tambah Data</a>
    </div>
    <div class="container-sm">
        <table class="table table-bordered text-center">
            <tr class="text-center">
                <th>No</th>
                <th>Nama</th>
                <th>Kelas</th>
                <th>Jurusan</th>
                <th>Aksi</th>
            </tr>

            @foreach ($students as $index => $s)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $s->nama }}</td>
                    <td>{{ $s->kelas }}</td>
                    <td>{{ $s->jurusan }}</td>
                    <td class="d-flex gap-3 justify-content-center">
                        <a href="{{ route('students.show', $s->id) }}" class="btn btn-secondary">Detail</a>

                        <a href="{{ route('students.edit', $s->id) }}" class="btn btn-primary">Edit</a>
                        <form action="{{ route('students.destroy', $s->id) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit" onclick="return confirm('Hapus Data??')" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
