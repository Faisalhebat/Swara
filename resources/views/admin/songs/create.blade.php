@extends('layouts.admin')

@section('title', 'Tambah Lagu')
@section('breadcrumb', 'Perpustakaan Lagu › Form Lagu')
@section('page_title', 'Form Lagu dan Materi')

@section('content')
    @include('admin.songs._form')
@endsection
