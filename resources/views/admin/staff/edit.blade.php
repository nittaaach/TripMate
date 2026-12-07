@extends('layouts.admin')

@section('title', 'Edit Staff & Hak Akses — Admin TripMate')
@section('page_title', 'Edit Staff: ' . $staff->name)
@section('page_subtitle', 'Perbarui profil staff, status aktif, serta modul apa saja yang boleh diakses')

@section('content')
<form action="{{ route('admin.staff.update', $staff) }}" method="POST">
    @csrf
    @method('PUT')
    @include('admin.staff._form')
</form>
@endsection
