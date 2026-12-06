@extends('layouts.admin')

@section('title', 'Edit Evaluasi')
@section('breadcrumb', 'Evaluasi Kemampuan › Form Evaluasi')
@section('page_title', 'Form Evaluasi')

@section('content')
    @include('admin.skill-assessments._form', ['assessment' => $skillAssessment])
@endsection
