@extends('layouts.admin')

@section('title', 'Edit Pertunjukan')
@section('breadcrumb', 'Pertunjukan / Edit')
@section('page_title', 'Form Pertunjukan')

@section('content')
    @include('admin.performances._form', ['performance' => $performance])
@endsection
