@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h1 class="card-title mb-3">Daftar Categories</h1>

                    {{-- Menampilkan pesan sukses jika ada --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if (!empty($categories))
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Created At</th>
                                    <th width="150px">Actions</th> {{-- Kolom Baru --}}
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categories as $category)
                                    <tr>
                                        <td>{{ $category['id'] ?? '' }}</td>
                                        <td>{{ $category['name'] ?? '' }}</td>
                                        <td>{{ $category['description'] ?? '' }}</td>
                                        <td>{{ $category['created_at'] ?? '' }}</td>
                                        <td>
                                            {{-- Form Delete --}}
                                            <form action="{{ route('categories.destroy', $category['id']) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <p class="card-text">Belum ada data categories.</p>
                    @endif
                </div>
                <div class="card-footer bg-transparent border-0 mb-3 ms-3">
                    <a href="{{ route('categories.create') }}" class="btn btn-primary">Create Category</a>
                </div>
            </div>
        </div>
    </div>
@endsection