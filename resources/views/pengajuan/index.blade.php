@extends('layouts.app')

@section('content')

<div class="container">
    <div class="card shadow">
       <div class="card-header text-white" style="background-color: #10b981;">c
            <h3>Form Pengajuan Pinjaman</h3>
        </div>

        <div class="card-body">

            <form>

                <div class="mb-3">
                    <label>Nama Lengkap</label>
                    <input type="text" class="form-control">
                </div>

                <div class="mb-3">
                    <label>NIK</label>
                    <input type="text" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Alamat</label>
                    <textarea class="form-control"></textarea>
                </div>

                <div class="mb-3">
                    <label>Nominal Pinjaman</label>
                    <input type="number" class="form-control">
                </div>

                <div class="mb-3">
                    <label>Jangka Waktu</label>
                    <select class="form-select">
                        <option>6 Bulan</option>
                        <option>12 Bulan</option>
                        <option>24 Bulan</option>
                    </select>
                </div>

                <button class="btn btn-success">
                    Ajukan Pinjaman
                </button>

            </form>

        </div>
    </div>
</div>

@endsection