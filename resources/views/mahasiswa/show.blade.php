@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Detail Mahasiswa</h5>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th width="200">NIM</th>
                <td>2024001</td>
            </tr>
            <tr>
                <th>Nama Lengkap</th>
                <td>Budi Santoso</td>
            </tr>
            <tr>
                <th>Program Studi</th>
                <td>Teknik Informatika</td>
            </tr>
        </table>
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection