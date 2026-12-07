@extends('layouts.admin')

@section('title', 'Tambah Staff Baru — Admin TripMate')
@section('page_title', 'Tambah Akun Staff Baru')
@section('page_subtitle', 'Daftarkan anggota tim baru dan tentukan hak akses operasional atau master data')

@section('content')
<form action="{{ route('admin.staff.store') }}" method="POST">
    @csrf
    @include('admin.staff._form')
</form>
@endsection
