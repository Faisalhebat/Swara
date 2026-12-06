@extends('layouts.app')

@section('title', trim($__env->yieldContent('title', 'Beranda Anggota')))
@section('body_class', 'd-flex flex-column min-vh-100')

@push('styles')
    <style>
        .swara-navbar {
            background-color: #ffffff;
            border-bottom: 1px solid var(--swara-border);
        }
        .swara-navbar .brand-badge {
            width: 34px;
            height: 34px;
            border-radius: 9px;
        }
        .swara-top-link {
            padding: 0.45rem 0.85rem;
            border-radius: 10px;
            color: #4a4540;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
            transition: background-color 0.15s ease, color 0.15s ease;
        }
        .swara-top-link:hover {
            background-color: var(--swara-cream-soft);
            color: var(--swara-brown);
        }
        .swara-top-link.active {
            background-color: var(--swara-brown);
            color: #ffffff;
            font-weight: 600;
        }
    </style>
@endpush

@section('layout')
    <x-member.navbar />

    <main class="container-xl py-4 flex-grow-1">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        @yield('content')
    </main>

    <x-footer />
@endsection
