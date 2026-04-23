@extends('layouts.app')

@section('content')
    <h1 class="text-center fw-bold">Detail Data Student</h1>

    <div class="container-sm">
        <table class="table table-bordered">
    </div>

    <div class="container-sm d-flex justify-content-center">
        <a href="{{ route('students.index') }}" class="btn btn-primary">Kembali</a>
    </div>
    <div class="container-sm">
        <table class="table table-bordered">
            <tr>
                <td>Nama</td>
                <td>{{ $student->nama }}</td>
            </tr>
            <tr>
                <td>Kelas</td>
                <td>{{ $student->kelas }}</td>
            </tr>
            <tr>
                <td>Jurusan</td>
                <td>{{ $student->jurusan }}</td>
            </tr>
            <tr>
                <td>Jenis kelamin</td>
                <td>{{ $student->jenis_kelamin }}</td>

            </tr>
            <tr>
                <td>Tanggal ladir</td>
                <td>{{ $student->tanggal_lahir }}</td>

            </tr>
            <tr>
                <td>Alamat</td>
                <td>{{ $student->alamat }}</td>
            </tr>
            </tr>
        </table>
    </div>
@endsection
