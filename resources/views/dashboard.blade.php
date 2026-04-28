@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h2 class="mb-4">Dashboard Kendaraan</h2>

    <a href="/kendaraan/create" class="btn btn-primary mb-3">+ Tambah Kendaraan</a>

    <div class="card">
        <div class="card-header bg-dark text-white">
            Data Kendaraan
        </div>

        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Plat Nomor</th>
                        <th>Jenis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    {{-- nanti data masuk sini --}}
                    <tr>
                        <td>1</td>
                        <td>BK 1234 ABC</td>
                        <td>Mobil</td>
                        <td>
                            <a href="#" class="btn btn-success btn-sm">Masuk</a>
                            <a href="#" class="btn btn-danger btn-sm">Hapus</a>
                        </td>
                    </tr>
                </tbody>

            </table>
        </div>
    </div>

</div>
@endsection