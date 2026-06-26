@extends('layouts.app')

@section('content')

<div class="container">

<h2 class="mb-4">Data Pinjaman</h2>

<table class="table table-bordered">

<thead class="table-success">

<tr>

<th>No</th>

<th>Jenis Pinjaman</th>

<th>Maksimal</th>

<th>Bunga</th>

</tr>

</thead>

<tbody>

<tr>
<td>1</td>
<td>Pinjaman Usaha</td>
<td>Rp20.000.000</td>
<td>1%</td>
</tr>

<tr>
<td>2</td>
<td>Pinjaman Pendidikan</td>
<td>Rp2.000.000</td>
<td>0.5%</td>
</tr>

<tr>
<td>3</td>
<td>Pinjaman Darurat</td>
<td>Rp1.000.000</td>
<td>0%</td>
</tr>

</tbody>

</table>

</div>

@endsection