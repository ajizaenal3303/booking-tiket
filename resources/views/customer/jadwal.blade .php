@extends('layouts.app')

@section('content')
<h2>Jadwal Keberangkatan</h2>
<table border="1">
<tr><th>Tujuan</th><th>Tanggal</th><th>Jam</th><th>Kursi</th><th>Aksi</th></tr>
@foreach($jadwals as $j)
<tr>
  <td>{{ $j->tujuan }}</td>
  <td>{{ $j->tanggal }}</td>
  <td>{{ $j->jam }}</td>
  <td>{{ $j->jumlah_kursi }}</td>
  <td>
    <form action="/pesan" method="POST">
      @csrf
      <input type="hidden" name="jadwal_id" value="{{ $j->id }}">
      <input type="number" name="nomor_kursi" placeholder="Nomor Kursi">
      <button type="submit">Pesan</button>
    </form>
  </td>
</tr>
@endforeach
</table>
@endsection
