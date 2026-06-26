@extends('layouts.app')

@section('content')

<div class="p-5 mb-4 text-white rounded shadow" style="background-color: #047857;">    <h1>Selamat Datang di KDKMP</h1>
    <p>
        Unit Simpan Pinjam yang memberikan pelayanan simpanan dan pinjaman
        secara mudah, aman, dan terpercaya.
    </p>

    <a href="/pengajuan" class="btn btn-warning">
        Ajukan Pinjaman
    </a>
</div>

<div class="row">

    <div class="col-md-4 mb-3">
        <div class="card shadow">
            <div class="card-body text-center">
                <h3>💰</h3>
                <h5>Simpanan</h5>
                <p>Melayani Simpanan Pokok, Wajib dan Sukarela.</p>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow">
            <div class="card-body text-center">
                <h3>💳</h3>
                <h5>Pinjaman</h5>
                <p>Pinjaman dengan proses cepat dan bunga ringan.</p>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow">
            <div class="card-body text-center">
                <h3>👥</h3>
                <h5>Anggota</h5>
                <p>Melayani seluruh Masyarakat KDKMP dengan pelayanan terbaik.</p>
            </div>
        </div>
    </div>

</div>

@endsection