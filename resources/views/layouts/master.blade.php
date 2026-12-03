<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }} | @yield('title')</title>

    <link rel="icon" href="{{ url($setting->path_logo) }}" type="image/png">

    {{-- ========== HEAD: semua link CSS ada di sini (AdminLTE 4) ========== --}}
    @include('layouts.head')

    {{-- CSS tambahan per halaman --}}
    @stack('css')
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">

        <!-- HEADER (navbar) -->
        @includeIf('layouts.header')

        <!-- SIDEBAR -->
        @includeIf('layouts.sidebar')

        <!-- MAIN CONTENT -->
        <main class="app-main">
            <!-- Content header -->
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">@yield('title')</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                @section('breadcrumb')
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                @show
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content -->
            <div class="app-content">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>
        </main>

        <!-- FOOTER -->
        @includeIf('layouts.footer')
    </div>
    <!-- ./app-wrapper -->

    {{-- ========== SCRIPT: semua script dasar ada di sini ========== --}}
    @include('layouts.scripts')

    {{-- Script tambahan per halaman --}}
    @stack('scripts')
</body>

</html>
