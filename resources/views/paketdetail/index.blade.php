@extends('layouts.master')

@section('title')
    Transaksi Baru
@endsection

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active" aria-current="page">Transaksi Baru</li>
@endsection

@push('scripts')
    <script>
        window.transaksiDataUrl = '{{ route('transaksi.data', ['id' => $paket->id_paket]) }}';
        window.transaksiStoreUrl = '{{ route('transaksi.store') }}';
    </script>
    <script src="{{ asset('js/paketdetail/index.js') }}?v={{ filemtime(public_path('js/paketdetail/index.js')) }}"></script>
@endpush

@push('css')
    <style>
        /* Transaksi Baru - memakai variabel tema AdminLTE 4 (otomatis mengikuti mode terang/gelap) */
        .trx-step {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            flex: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: var(--bs-primary);
            color: #fff;
            font-weight: 700;
            font-size: .85rem;
            margin-right: .6rem;
        }

        .trx-label {
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .04em;
            color: var(--bs-secondary-color);
            margin-bottom: .35rem;
            display: block;
        }

        .trx-tiles {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: .5rem;
        }

        .trx-tile {
            padding: .7rem .5rem;
            font-weight: 600;
        }

        .trx-tile i {
            margin-right: .35rem;
        }

        /* Pilihan pelanggan lama / baru */
        .trx-seg .btn {
            padding: .7rem .5rem;
            line-height: 1.25;
        }

        .trx-seg .btn small {
            display: block;
            font-weight: 400;
            opacity: .75;
        }

        .btn-cari-customer {
            width: 100%;
            text-align: left;
            padding: .7rem 1rem;
            border: 2px dashed var(--bs-border-color);
            background: var(--bs-tertiary-bg);
            color: var(--bs-body-color);
            border-radius: .5rem;
        }

        .btn-cari-customer:hover {
            border-color: var(--bs-primary);
            color: var(--bs-primary);
        }

        .trx-picked {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin-top: .75rem;
            padding: .6rem .8rem;
            border: 1px solid var(--bs-success);
            background: var(--bs-success-bg-subtle);
            border-radius: .5rem;
        }

        .trx-picked .av {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: var(--bs-success);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex: none;
        }

        .trx-picked .meta {
            flex: 1;
            min-width: 0;
        }

        .trx-picked .meta b,
        .trx-picked .meta span {
            display: block;
        }

        .trx-picked .meta span {
            font-size: .8rem;
            color: var(--bs-secondary-color);
        }

        /* Tombol pilih layanan */
        .trx-kategori {
            width: 100%;
            display: flex;
            align-items: center;
            gap: .8rem;
            text-align: left;
            padding: .7rem 1rem;
            background: var(--bs-tertiary-bg);
            color: var(--bs-body-color);
            border: 2px dashed var(--bs-border-color);
            border-radius: .5rem;
        }

        .trx-kategori:hover {
            border-color: var(--bs-primary);
        }

        .trx-kategori.terpilih {
            border-style: solid;
            border-color: var(--bs-primary);
            background: var(--bs-primary-bg-subtle);
        }

        .trx-kategori .ic {
            width: 40px;
            height: 40px;
            border-radius: .5rem;
            background: var(--bs-primary);
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex: none;
        }

        .trx-kategori .tx {
            flex: 1;
            min-width: 0;
        }

        .trx-kategori .tx b,
        .trx-kategori .tx span {
            display: block;
        }

        .trx-kategori .tx span {
            font-size: .8rem;
            color: var(--bs-secondary-color);
        }

        .trx-info-bayar {
            display: none;
            margin-top: .6rem;
            padding: .55rem .8rem;
            font-size: .85rem;
            border-radius: .4rem;
            background: var(--bs-warning-bg-subtle);
            color: var(--bs-warning-text-emphasis);
        }

        /* Ringkasan */
        .trx-summary {
            position: sticky;
            top: calc(var(--lte-app-header-height, 57px) + 1rem);
        }

        .trx-summary .top {
            padding: 1.1rem 1.25rem;
            background: var(--bs-primary);
            color: #fff;
            border-radius: .375rem .375rem 0 0;
        }

        .trx-total {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1.2;
            transition: transform .2s;
        }

        .trx-total.bump {
            transform: scale(1.05);
        }

        .trx-total .cur {
            font-size: 1rem;
            font-weight: 600;
            margin-right: .3rem;
            opacity: .85;
        }

        .trx-rumus {
            font-size: .8rem;
            opacity: .85;
            min-height: 1.1em;
        }

        .trx-summary .r {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            padding: .5rem 1.25rem;
            border-bottom: 1px solid var(--bs-border-color);
            font-size: .9rem;
        }

        .trx-summary .r>span:first-child {
            color: var(--bs-secondary-color);
        }

        .trx-summary .r>span:last-child {
            text-align: right;
            font-weight: 600;
            word-break: break-word;
        }

        .trx-chip {
            display: inline-block;
            padding: .2em .6em;
            border-radius: 1rem;
            font-size: .75rem;
            font-weight: 700;
        }

        .trx-chip.ok {
            background: var(--bs-success-bg-subtle);
            color: var(--bs-success-text-emphasis);
        }

        .trx-chip.warn {
            background: var(--bs-warning-bg-subtle);
            color: var(--bs-warning-text-emphasis);
        }

        /* Bar bawah layar kecil */
        .trx-mobilebar {
            display: none;
        }

        @media (max-width: 991.98px) {
            #form-paket {
                padding-bottom: 5rem;
            }

            .trx-summary .foot {
                display: none;
            }

            .trx-mobilebar {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 1rem;
                position: fixed;
                left: 0;
                right: 0;
                bottom: 0;
                z-index: 1030;
                padding: .6rem 1rem;
                background: var(--bs-body-bg);
                border-top: 1px solid var(--bs-border-color);
                box-shadow: 0 -2px 8px rgba(0, 0, 0, .12);
            }

            .trx-mobilebar small {
                display: block;
                color: var(--bs-secondary-color);
                font-size: .7rem;
            }

            .trx-mobilebar b {
                font-size: 1.15rem;
            }
        }

        /* Modal pilih customer */
        .cust-search {
            position: relative;
        }

        .cust-search>.bi-search {
            position: absolute;
            left: .9rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--bs-secondary-color);
        }

        .cust-search .form-control {
            padding-left: 2.4rem;
            padding-right: 2.4rem;
        }

        .cust-search-clear {
            position: absolute;
            right: .5rem;
            top: 50%;
            transform: translateY(-50%);
            border: 0;
            background: none;
            color: var(--bs-secondary-color);
            font-size: 1.1rem;
        }

        .cust-count {
            margin: .5rem 0;
            font-size: .8rem;
            color: var(--bs-secondary-color);
        }

        .cust-table-wrap {
            max-height: 50vh;
            overflow-y: auto;
        }

        .cust-table-wrap thead th {
            position: sticky;
            top: 0;
            background: var(--bs-body-bg);
            z-index: 1;
        }

        .cust-row {
            cursor: pointer;
        }

        mark.hl {
            padding: 0 .1em;
            background: var(--bs-warning-bg-subtle);
            color: inherit;
            border-radius: .15rem;
        }
    </style>
@endpush

@section('content')
    <form action="{{ route('transaksi.simpan') }}" method="POST" class="form-paket" id="form-paket" novalidate>
        @csrf
        <input type="hidden" name="id_paket" id="id_paket" value="{{ $paket->id_paket }}">
        <input type="hidden" name="id_customer" id="id_customer">
        <input type="hidden" name="total_harga" id="total_harga_hidden">
        <input type="hidden" name="status_paket" id="status_paket" value="menunggu antrian">
        <input type="hidden" name="id_kategori" id="id_kategori" value="{{ old('id_kategori') }}">
        <input type="hidden" id="harga">
        {{-- Diisi otomatis berdasarkan tipe pembayaran. Server tetap menentukan nilai akhirnya. --}}
        <input type="hidden" name="status_pembayaran" id="status_pembayaran" value="sudah dibayar">

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="list-unstyled mb-0">
                    @foreach ($errors->all() as $error)
                        <li><i class="bi bi-exclamation-circle me-1"></i> {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            {{-- ================= KOLOM KIRI: FORM ================= --}}
            <div class="col-lg-8">

                {{-- 1. PELANGGAN --}}
                <div class="card card-primary card-outline mb-4">
                    <div class="card-header">
                        <h3 class="card-title"><span class="trx-step">1</span>Data Pelanggan</h3>
                    </div>
                    <div class="card-body">
                        <div class="fw-semibold mb-2">Customer sudah pernah laundry di sini?</div>
                        <div class="btn-group w-100 mb-3 trx-seg" role="group">
                            <button type="button" id="mode-lama" class="btn btn-outline-primary active">
                                <i class="bi bi-clock-history"></i> Sudah pernah
                                <small>Pilih dari daftar</small>
                            </button>
                            <button type="button" id="mode-baru" class="btn btn-outline-primary">
                                <i class="bi bi-person-plus"></i> Belum pernah
                                <small>Input customer baru</small>
                            </button>
                        </div>

                        {{-- Mode lama --}}
                        <div id="panel-lama" class="mb-3">
                            <button type="button" class="btn-cari-customer" onclick="tampilCustomer()">
                                <i class="bi bi-search me-1"></i> Cari &amp; pilih customer
                            </button>
                            <div class="trx-picked" id="picked-box" style="display:none;">
                                <div class="av" id="picked-av">A</div>
                                <div class="meta">
                                    <b id="picked-nama">-</b>
                                    <span id="picked-kode">-</span>
                                </div>
                                <button type="button" class="btn btn-outline-secondary btn-sm"
                                    onclick="tampilCustomer()">Ganti</button>
                            </div>
                        </div>

                        {{-- Mode baru --}}
                        <div class="alert alert-info py-2" id="hint-baru" style="display:none;">
                            <i class="bi bi-info-circle me-1"></i> Data di bawah akan disimpan sebagai
                            <b>customer baru</b> saat transaksi disimpan.
                        </div>

                        <div class="mb-3">
                            <label class="trx-label" for="nama_customer"><i class="bi bi-person me-1"></i> Nama
                                Customer</label>
                            <input type="text" name="nama_customer" id="nama_customer" class="form-control"
                                placeholder="Nama pelanggan" value="{{ old('nama_customer') }}" autocomplete="off">
                        </div>
                        <div class="row">
                            <div class="col-sm-5 mb-3 mb-sm-0">
                                <label class="trx-label" for="telepon"><i class="bi bi-telephone me-1"></i> No
                                    Telepon</label>
                                <input type="text" class="form-control" name="telepon" id="telepon"
                                    placeholder="08xxxxxxxxxx" value="{{ old('telepon') }}">
                            </div>
                            <div class="col-sm-7">
                                <label class="trx-label" for="alamat"><i class="bi bi-geo-alt me-1"></i> Alamat</label>
                                <textarea name="alamat" id="alamat" rows="2" class="form-control" placeholder="Alamat lengkap">{{ old('alamat') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 2. DETAIL LAUNDRY --}}
                <div class="card card-primary card-outline mb-4">
                    <div class="card-header">
                        <h3 class="card-title"><span class="trx-step">2</span>Detail Laundry</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="trx-label">Layanan Laundry</label>
                            <button type="button" class="trx-kategori" id="btn-kategori" onclick="tampilKategori()">
                                <div class="ic"><i class="bi bi-tags"></i></div>
                                <div class="tx">
                                    <b id="kategori-judul">Pilih Layanan Laundry</b>
                                    <span id="kategori-sub">Klik untuk memilih kategori &amp; harga per Kg</span>
                                </div>
                                <i class="bi bi-chevron-right text-secondary"></i>
                            </button>
                            <input type="hidden" name="nama_kategori" id="nama_kategori">
                        </div>

                        <div>
                            <label class="trx-label" for="berat_total">Berat Laundry</label>
                            <div class="input-group input-group-lg trx-stepper">
                                <button type="button" class="btn btn-outline-secondary btn-step" data-step="-0.5"
                                    aria-label="Kurangi berat"><i class="bi bi-dash-lg"></i></button>
                                <input type="number" class="form-control text-center" name="berat_total"
                                    id="berat_total" min="0" step="0.1" placeholder="0"
                                    value="{{ old('berat_total') }}" required>
                                <span class="input-group-text">Kg</span>
                                <button type="button" class="btn btn-outline-secondary btn-step" data-step="0.1"
                                    aria-label="Tambah berat"><i class="bi bi-plus-lg"></i></button>
                            </div>
                            <div class="trx-quick d-flex flex-wrap align-items-center gap-2 mt-2">
                                <span class="text-secondary small">Cepat:</span>
                                @foreach ([1, 2, 3, 5, 10] as $q)
                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                        data-set="{{ $q }}">{{ $q }} Kg</button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- 3. PENGAMBILAN & PEMBAYARAN --}}
                <div class="card card-primary card-outline mb-4">
                    <div class="card-header">
                        <h3 class="card-title"><span class="trx-step">3</span>Pengambilan &amp; Pembayaran</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="trx-label">Tipe Pengambilan</label>
                            <div class="trx-tiles">
                                @foreach ($tipePengambilan as $i => $item)
                                    <input type="radio" class="btn-check" name="tipe_pengambilan"
                                        id="ambil-{{ $i }}" value="{{ $item }}" autocomplete="off"
                                        {{ old('tipe_pengambilan', $tipePengambilan[0]) === $item ? 'checked' : '' }}>
                                    <label class="btn btn-outline-primary trx-tile" for="ambil-{{ $i }}">
                                        <i class="bi {{ $item === 'diantar' ? 'bi-truck' : 'bi-bag' }}"></i>
                                        {{ ucfirst($item) }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="trx-label">Tipe Pembayaran</label>
                            <div class="trx-tiles">
                                @foreach ($metodePembayaran as $kode => $metode)
                                    <input type="radio" class="btn-check" name="tipe_pembayaran"
                                        id="bayar-{{ $kode }}" value="{{ $kode }}" autocomplete="off"
                                        {{ old('tipe_pembayaran', array_key_first($metodePembayaran)) === $kode ? 'checked' : '' }}>
                                    <label class="btn btn-outline-primary trx-tile" for="bayar-{{ $kode }}">
                                        <i class="bi {{ $kode === 'tunai' ? 'bi-cash-coin' : 'bi-credit-card' }}"></i>
                                        {{ $metode['label'] }}
                                    </label>
                                @endforeach
                            </div>
                            <div class="trx-info-bayar" id="info_tipe_pembayaran"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ================= KOLOM KANAN: RINGKASAN ================= --}}
            <div class="col-lg-4">
                <div class="card trx-summary mb-4">
                    <div class="top">
                        <small>Total Bayar</small>
                        <div class="trx-total" id="tampil-total"><span class="cur">Rp</span>0</div>
                        <div class="trx-rumus" id="tampil-rumus">Pilih tipe laundry &amp; isi berat</div>
                    </div>

                    <div class="rows">
                        <div class="r"><span>Pelanggan</span><span id="sum-customer">-</span></div>
                        <div class="r"><span>Tipe laundry</span><span id="sum-kategori">-</span></div>
                        <div class="r"><span>Harga / Kg</span><span id="sum-harga">-</span></div>
                        <div class="r"><span>Berat</span><span id="sum-berat">-</span></div>
                        <div class="r"><span>Pengambilan</span><span id="sum-ambil">-</span></div>
                        <div class="r"><span>Status bayar</span><span><span class="trx-chip ok"
                                    id="status_pembayaran_tampil">Sudah dibayar</span></span></div>
                    </div>

                    <div class="foot card-footer">
                        <button type="submit" class="btn btn-success btn-lg w-100 btn-simpan">
                            <i class="bi bi-save"></i> Simpan Paket Baru
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bar bawah (khusus layar kecil) --}}
        <div class="trx-mobilebar">
            <div class="t"><small>Total Bayar</small><b id="mobile-total">Rp 0</b></div>
            <button type="submit" class="btn btn-success btn-simpan"><i class="bi bi-save"></i> Simpan</button>
        </div>
    </form>

    @includeIf('paketdetail.kategori')
    @includeIf('paketdetail.customer')
@endsection
