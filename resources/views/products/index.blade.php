@extends('templates.layoutApp')

@push('style')
<style>
    #table-pagination {
        display: flex !important;
        justify-content: flex-end !important;
        align-items: center;
        padding-top: .75rem;
        border-top: 1px solid var(--bs-border-color);
    }

    #table-pagination .tabulator-paginator {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end !important;
        gap: .4rem;
        width: auto;
        margin: 0 !important;
        text-align: right !important;
        color: var(--bs-secondary-color);
        font-size: .875rem;
    }

    /* Page Size */
    #table-pagination .tabulator-page-size {
        border: 1px solid var(--bs-border-color) !important;
        background-color: var(--bs-body-bg) !important;
        color: var(--bs-body-color) !important;
        border-radius: .5rem !important;
        padding: .3rem .6rem !important;
        margin: 0 .75rem 0 .35rem !important;
    }

    /* Tombol First, Prev, angka, Next, Last */
    #table-pagination .tabulator-page {
        min-width: 2.3rem;
        margin: 0 !important;
        padding: .35rem .75rem !important;
        border: 1px solid var(--bs-border-color) !important;
        border-radius: .5rem !important;
        background: var(--bs-body-bg) !important;
        color: var(--bs-body-color) !important;
        font-weight: 500;
        transition: all .15s ease-in-out;
    }

    #table-pagination .tabulator-page:not(.disabled):hover {
        background: var(--bs-primary) !important;
        border-color: var(--bs-primary) !important;
        color: #fff !important;
        transform: translateY(-1px);
        cursor: pointer;
    }

    /* Halaman aktif */
    #table-pagination .tabulator-page.active {
        background: var(--bs-primary) !important;
        border-color: var(--bs-primary) !important;
        color: #fff !important;
        box-shadow: 0 2px 6px rgba(13, 110, 253, .35);
    }

    /* Tombol nonaktif */
    #table-pagination .tabulator-page:disabled,
    #table-pagination .tabulator-page.disabled {
        opacity: .4;
        cursor: not-allowed;
    }

    #table-pagination .tabulator-pages {
        display: inline-flex;
        gap: .3rem;
        margin: 0 .3rem;
    }
</style>
@endpush

@section('content')

<!--begin::App Content Header-->
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Products</h1>
            </div>

            <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item">
                            <a href="#">Home</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            Products
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!--end::App Content Header-->

<!--begin::App Content-->
<div class="app-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Data Products</h3>
                    </div>

                    <div class="card-body">
                        <div class="card-tools mb-3">
                            <div class="input-group input-group-sm" style="width: 16rem">
                                <span class="input-group-text">
                                    <i class="bi bi-search"></i>
                                </span>
                                <input
                                    id="table-filter"
                                    type="search"
                                    class="form-control"
                                    placeholder="Filter rows..."
                                    aria-label="Filter rows"
                                />
                            </div>
                        </div>

                        <div class="mb-3">
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#createProductModal">
                                <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
                                PRODUCT
                            </button>
                        </div>

                        <div class="d-flex gap-2 mb-3">
                            <button id="export-csv" type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-filetype-csv me-1"></i>
                                Export CSV
                            </button>

                            <button id="export-json" type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-filetype-json me-1"></i>
                                Export JSON
                            </button>

                            <button id="print-table" type="button" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-printer me-1"></i>
                                Print
                            </button>
                        </div>

                        <div id="product-table" aria-label="Products"></div>

                        <div id="table-pagination" class="mt-2"></div>
                    </div>
                </div>

                <!-- Form tersembunyi untuk hapus data -->
                <form id="delete-form" method="POST" style="display:none;">
                    @csrf
                    @method('DELETE')
                </form>

            </div>
        </div>
    </div>
</div>
<!--end::App Content-->

@endsection

@section('modal')
    @include('products.modal')
@endsection

@push('script')

<script
    src="https://cdn.jsdelivr.net/npm/tabulator-tables@6.6.1/dist/js/tabulator.min.js"
    crossorigin="anonymous">
</script>

<script>
    // Fungsi HAPUS (dipanggil dari tombol "Hapus" di tabel)
    function deleteProduct(id) {
        if (!confirm('Yakin ingin menghapus produk ini?')) return;

        const form = document.getElementById('delete-form');
        form.action = "{{ url('products') }}/" + id;
        form.submit();
    }

    document.addEventListener('DOMContentLoaded', () => {

        const table = new Tabulator('#product-table', {
            ajaxURL: "{{ route('products.api') }}",
            layout: 'fitColumns',
            filterMode: 'local',
            pagination: 'local',
            paginationElement: document.getElementById('table-pagination'),
            paginationSize: 10,
            paginationSizeSelector: [10, 25, 50, 100],
            movableColumns: true,

            columns: [
                {
                    title: 'ID',
                    field: 'id',
                    width: 80,
                    headerSort: true
                },
                {
                    title: 'Product Name',
                    field: 'name',
                },
                {
                    title: 'Price',
                    field: 'price',
                },
                {
                    title: 'Stock',
                    field: 'stock',
                    width: 120,
                },
                {
                    title: 'Aksi',
                    field: 'id',
                    formatter: function(cell) {
                        var id = cell.getValue();
                        var editUrl = "{{ url('products') }}/" + id + "/edit";

                        return `<a href="${editUrl}" class="btn btn-success btn-sm">Edit</a>
                        <button onclick="deleteProduct(${id})" class="btn btn-danger btn-sm">Hapus</button>`;
                    },
                    headerSort: false,
                    borderless: true,
                    width: 200,
                    hozAlign: 'center',
                },
            ],
        });

        document.getElementById('table-filter')
            .addEventListener('input', (e) => {
                const value = e.target.value;

                if (value) {
                    table.setFilter('name', 'like', value);
                } else {
                    table.clearFilter();
                }
            });

        document.getElementById('export-csv')
            .addEventListener('click', () => {
                table.download('csv', 'products.csv');
            });

        document.getElementById('export-json')
            .addEventListener('click', () => {
                table.download('json', 'products.json');
            });

        document.getElementById('print-table')
            .addEventListener('click', () => {
                table.print(false, true);
            });

    });
</script>

@endpush