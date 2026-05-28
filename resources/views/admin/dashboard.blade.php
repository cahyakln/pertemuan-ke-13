@extends('admin.layouts.app')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
</div>

<!-- Content Row - Stats Cards -->
<div class="row">

    <!-- Card 1: Total Pengguna -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Pengguna</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            @php
                                $userCount = \App\Models\User::count();
                            @endphp
                            {{ $userCount }} Pengguna
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 2: Total Kategori -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Total Kategori</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            @php
                                $categoryCount = \App\Models\Category::count();
                            @endphp
                            {{ $categoryCount }} Kategori
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-tags fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card 3: Total Berita -->
    <div class="col-xl-4 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Total Berita</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            @php
                                $articleCount = \App\Models\Article::count();
                            @endphp
                            {{ $articleCount }} Berita
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-newspaper fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Additional Dashboard Content (Optional) -->
<div class="row">
    <div class="col-lg-12">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Selamat Datang di Dashboard Admin</h6>
            </div>
            <div class="card-body">
                <p>Anda login sebagai: <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->email }})</p>
                <p>Sistem Web Berita siap digunakan. Gunakan menu di sidebar untuk mengelola:</p>
                <ul>
                    <li><strong>Pengguna</strong> - Mengelola akun admin dan penulis</li>
                    <li><strong>Kategori</strong> - Mengelola kategori berita</li>
                    <li><strong>Berita</strong> - Mengelola artikel berita</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection