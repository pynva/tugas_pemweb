@extends('layouts.main4')

@section('content')
  <div class="container mt-4">
    <h3>Daftar Mahasiswa</h3>
    {{-- kirim data students ke komponen tabel --}}
    <x-tables :students="$students" />
  </div>
@endsection
