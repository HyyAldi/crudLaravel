@extends('layouts.app')

@section('content')
    <h1 class="text-center fw-bold ">Tambah Data Students</h1>
    <div class="d-flex justify-content-center m-3">
        <a href="{{ route('students.index') }}" class="btn btn-primary">Kembali</a>
    </div>
    <div class="container-sm ">
        <form action="{{ route('students.store') }}" method="POST">
            @csrf
            <table class="table table-bordered table-sm">
                <tr>
                    <td>Masukkan nama</td>
                    <td><input type="text" name="nama" class="w-100"></td>
                </tr>
                <tr>
                    <td>Pilih kelas</td>
                    <td><select name="kelas" id="" class="w-100">
                            <option value="X">X</option>
                            <option value="XI">XI</option>
                            <option value="XII">XII</option>
                        </select></td>
                </tr>
                <tr>
                    <td>Pilih jurusan</td>
                    <td><select name="jurusan" id="" class="w-100">
                            <option value="TKJ">TKJ</option>
                            <option value="AKL">AKL</option>
                            <option value="BD">BD</option>
                            <option value="TKR">TKR</option>
                            <option value="DPIB">DPIB</option>
                        </select></td>
                </tr>
                <tr>
                    <td>Pilih tanggal lahir</td>
                    <td><input type="date" name="tanggal_lahir" class="w-100"></td>
                </tr>
                <tr>
                    <td>Jenis kelamin</td>
                    <td><select name="jenis_kelamin" id="" class="w-100">
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select></td>
                </tr>
                <tr>
                    <td>Alamat</td>
                    <td>
                        <textarea name="alamat" id="" cols="30" rows="1" class="w-100"></textarea>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <button type="submit" class="btn btn-primary w-100">Tambah Data</button>
                    </td>
                </tr>
            </table>
        </form>
    </div>
@endsection
