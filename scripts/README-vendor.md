# Library frontend AdminLTE 4

Layout (`resources/views/layouts/head.blade.php` dan `scripts.blade.php`) memakai file lokal di
`public/adminlte4/vendor/` bila ada; jika tidak ada, otomatis memakai CDN.

## Sudah disertakan (lokal)
| Library | Versi | Folder |
|---|---|---|
| jQuery | 3.4.1 | vendor/jquery |
| Bootstrap JS bundle (+Popper) | 5.3.2 | vendor/bootstrap |
| DataTables + integrasi Bootstrap 5 | 1.10.19 | vendor/datatables |
| Moment | - | vendor/moment |
| Bootstrap Datepicker | 1.x | vendor/bootstrap-datepicker |
| Font Awesome | 4.7 | vendor/font-awesome |

CSS Bootstrap 5 sudah termasuk di `public/adminlte4/css/adminlte.min.css`.

## Belum bisa disertakan (jalankan sekali dengan internet)
Bootstrap Icons, SweetAlert2, Chart.js, OverlayScrollbars, font Source Sans 3:

    node scripts/install-vendor.mjs

Sebelum dijalankan, file-file tersebut tetap dimuat dari CDN.
