@extends('layouts.app')

@section('content')
    <h1 class="text-center fw-bold mb-3">Edit Data Students</h1>
    
    <div class="container-sm">
        <form action="{{route('students.update', $student->id)}}" method="POST">
            @csrf
            @method('PUT')

            <table class="table table-bordered table-sm">
            <tr>
                <td>Masukkan nama</td>
                <td><input type="text" name="nama" value="{{$student->nama}}"></td>
            </tr>
            <tr>
                <td>Pilih kelas</td>
                <td><select name="kelas" id="" class="w-100">
                    <option value="X"{{$student->kelas == 'X' ? 'selected' : ''}}>X</option>
                    <option value="XI"{{$student->kelas == 'XI' ? 'selected' : ''}}>XI</option>
                    <option value="XII"{{$student->kelas == 'XII' ? 'selected' : ''}}>XII</option>
                </select></td>
            </tr>
            <tr>
                <td>Pilih jurusan</td>
                <td><select name="jurusan" id="" class="w-100">
                    <option value="TKJ"{{$student->jurusan == 'TKJ' ? 'selected' : ''}}>TKJ</option>    
                    <option value="AKL"{{$student->jurusan == 'AKL' ? 'selected' : ''}}>AKL</option>    
                    <option value="BD"{{$student->jurusan == 'BD' ? 'selected' : ''}}>BD</option>    
                    <option value="TKR"{{$student->jurusan == 'TKR' ? 'selected' : ''}}>TKR</option>    
                    <option value="DPIB"{{$student->jurusan == 'DPIB' ? 'selected' : ''}}>DPIB</option>    
                </select></td>
            </tr>
            <tr>
                <td>Pilih tanggal lahir</td>
                <td><input type="date" name="tanggal_lahir" value="{{$student->tanggal_lahir}}" class="w-100"></td>
            </tr>
            <tr>
                <td>Jenis kelamin</td>
                <td><select name="jenis_kelamin" id="" class="w-100">
                    <option value="Laki-laki"{{$student->jenis_kelamin == 'Laki-laki' ? 'selected' : ''}}>Laki-laki</option>
                    <option value="Perempuan"{{$student->jenis_kelamin == 'Perempuan' ? 'selected' : ''}}>Perempuan</option>    
                </select></td>
            </tr>
            <tr>
                <td>Alamat</td>
                <td><textarea name="alamat" id="" cols="30" rows="1" class="w-100">{{$student->alamat}}</textarea></td>
            </tr>
            <tr>
                <td colspan="2"><button type="submit" class="btn btn-primary w-100" onclick="return confirm('Update Data??')">Update Data</button></td>
            </tr>
        </table>
        </form>
    </div>
@endsection