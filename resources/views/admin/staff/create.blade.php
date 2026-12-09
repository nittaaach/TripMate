@extends('layouts.admin')

@section('title', 'Tambah Staff Baru — TripMate Automotive Admin')
@section('page_title', 'Tambah Staff Baru')
@section('page_subtitle', 'Buat akun operasional staff dan tentukan hak akses modulnya')

@section('topbar_actions')
    <a href="{{ route('admin.staff.index') }}" class="tm-btn-secondary text-xs">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
        Kembali
    </a>
@endsection

@section('content')
<form action="{{ route('admin.staff.store') }}" method="POST">
    @csrf
    @include('admin.staff._form')
</form>
@endsection
