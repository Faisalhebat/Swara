@extends('layouts.admin')

@section('title', 'Tambah Evaluasi')
@section('breadcrumb', 'Evaluasi Kemampuan › Form Evaluasi')
@section('page_title', 'Form Evaluasi')

@section('content')
    @include('admin.skill-assessments._form', ['assessment' => null])
@endsection
