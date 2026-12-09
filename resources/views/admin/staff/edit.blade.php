@extends('layouts.admin')

@section('title', 'Edit Staff — TripMate Automotive Admin')
@section('page_title', 'Edit Staff: ' . $staff->name)
@section('page_subtitle', 'Perbarui profil, status keaktifan, dan izin akses modul ' . $staff->staff_code_formatted)

@section('topbar_actions')
    <a href="{{ route('admin.staff.index') }}" class="tm-btn-secondary text-xs">
        <span class="material-symbols-outlined text-[16px]">arrow_back</span>
        Kembali
    </a>
@endsection

@section('content')
<form action="{{ route('admin.staff.update', $staff) }}" method="POST">
    @csrf
    @method('PUT')
    @include('admin.staff._form')
</form>
@endsection
