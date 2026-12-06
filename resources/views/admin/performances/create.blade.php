@extends('layouts.admin')

@section('title', 'Tambah Pertunjukan')
@section('breadcrumb', 'Pertunjukan / Tambah')
@section('page_title', 'Form Pertunjukan')

@section('content')
    @include('admin.performances._form', ['performance' => null])
@endsection
