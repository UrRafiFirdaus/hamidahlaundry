{{-- Mencegah flash tema (light/dark) saat halaman dimuat --}}
<script>
    (() => {
        const root = document.documentElement;
        let stored = null;
        try { stored = localStorage.getItem('lte-theme'); } catch (e) {}
        let theme = 'light';
        if (stored === 'dark' || stored === 'light') theme = stored;
        else if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) theme = 'dark';
        root.setAttribute('data-bs-theme', theme);
        root.style.colorScheme = theme;
    })();
</script>

<!-- Font -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.0.12/index.css" crossorigin="anonymous">
<!-- OverlayScrollbars -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.11.0/styles/overlayscrollbars.min.css" crossorigin="anonymous">
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous">
<!-- Font Awesome 4 (untuk ikon "fa fa-*" lama yang masih dipakai di controller/halaman lain) -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" crossorigin="anonymous">

<!-- AdminLTE 4 -->
<link rel="stylesheet" href="{{ asset('adminlte4/css/adminlte.min.css') }}">

<!-- DataTables (Bootstrap 5) -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
<!-- Bootstrap Datepicker -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.10.0/css/bootstrap-datepicker3.min.css">
<!-- SweetAlert2 -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@10/dist/sweetalert2.min.css">

<!-- Kompatibilitas class lama (AdminLTE 2 / Bootstrap 3) -->
<link rel="stylesheet" href="{{ asset('css/adminlte4-compat.css') }}">
