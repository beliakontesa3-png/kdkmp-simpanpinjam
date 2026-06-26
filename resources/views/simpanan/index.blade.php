@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Data Simpanan</h2>

    <table class="table table-bordered table-striped">

        <thead class="table-primary">
            <tr>
                <th>No</th>
                <th>Jenis Simpanan</th>
                <th>Nominal</th>
                <th>Keterangan</th>
            </tr>
        </thead>

        <tbody>

            <tr>
                <td>1</td>
                <td>Simpanan Pokok</td>
                <td>Rp200.000</td>
                <td>Dibayar saat menjadi anggota</td>
            </tr>

            <tr>
                <td>2</td>
                <td>Simpanan Wajib</td>
                <td>Rp100.000 / Bulan</td>
                <td>Dibayar setiap bulan</td>
            </tr>

            <tr>
                <td>3</td>
                <td>Simpanan Sukarela</td>
                <td>Sesuai Kemampuan</td>
                <td>Tidak dibatasi</td>
            </tr>

        </tbody>

    </table>

</div>

@endsection