@extends('template.main')
@section('title', 'Supplier')
@section('content')

    <div class="content-wrapper">
        <div class="content-header">
            <div class="container-fluid">
                <div class="row mb-2">
                    <div class="col-sm-6">
                        <h1 class="m-0">@yield('title')</h1>
                    </div><div class="col-sm-6">
                        <ol class="breadcrumb float-sm-right">
                            <li class="breadcrumb-item"><a href="/">Home</a></li>
                            <li class="breadcrumb-item active">@yield('title')</li>
                        </ol>
                    </div></div></div></div>
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <div class="text-right">
                                    @can('create-supplier')
                                        {{-- Sesuaikan route ini dengan nama route untuk halaman form tambah supplier Anda --}}
                                        <a href="{{ route('admin.supplier.create') }}" class="btn btn-primary">
                                            <i class="fa-solid fa-plus"></i> Add Supplier
                                        </a>
                                    @endcan
                                </div>
                            </div>
                            <div class="card-body">
                                <table id="example1" class="table table-striped table-bordered table-hover text-center"
                                    style="width: 100%">
                                    <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Nama Supplier</th>
                                            <th>No Hp</th>
                                            <th>Alamat</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($suppliers as $supplier)
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $supplier->name }}</td>
                                                <td>{{ $supplier->telp }}</td>
                                                <td>{{ $supplier->address }}</td>
                                                <td>
                                                    @can('update-supplier')
                                                        {{-- Karena layout barunya menggunakan halaman terpisah, arahkan ke route edit --}}
                                                        <form class="d-inline" action="{{ route('admin.supplier.edit', $supplier->id) }}" method="GET">
                                                            <button type="submit" class="btn btn-success btn-sm mr-1">
                                                                <i class="fa-solid fa-pen"></i> Edit
                                                            </button>
                                                        </form>
                                                    @endcan

                                                    @can('delete-supplier')
                                                        <form class="d-inline" action="{{ route('admin.supplier.destroy', $supplier->id) }}" method="POST">
                                                            @csrf
                                                            @method('delete')
                                                            <button type="submit" class="btn btn-danger btn-sm" id="btn-delete">
                                                                <i class="fa-solid fa-trash-can"></i> Delete
                                                            </button>
                                                        </form>
                                                    @endcan
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            </div>
                        </div></div>
                </div>
        </div>
    </div>

@endsection