@extends('layouts.app')

@section('title', 'Article')

@push('style')
    <link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Article</h1>
                <div class="section-header-button">
                    <a href="{{ route('articles.create') }}" class="btn btn-primary">Add New</a>
                </div>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="#">Article</a></div>
                    <div class="breadcrumb-item">All Article</div>
                </div>
            </div>

            <div class="section-body">

                <div class="row">
                    <div class="col-12">
                        @include('layouts.alert')
                    </div>
                </div>

                <h2 class="section-title">Article List</h2>
                <p class="section-lead">Manage all articles, including editing and deleting.</p>

                <div class="row">
                    @foreach ($article as $item)
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="card">

                                <div class="card-header p-0" style="height:200px; overflow:hidden;">
                                    @if ($item->image)
                                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}"
                                            class="img-fluid w-100 h-100" style="object-fit: cover;">
                                    @else
                                        <img src="https://via.placeholder.com/400x200?text=No+Image"
                                            class="img-fluid w-100 h-100" style="object-fit: cover;">
                                    @endif
                                </div>

                                <div class="card-body">

                                    <h5 class="card-title">{{ $item->title }}</h5>

                                    <p class="text-muted">
                                        {{ Str::limit($item->description, 100, '...') }}
                                    </p>

                                    <div class="d-flex justify-content-between">

                                        <a href='{{ route('articles.show', $item->id) }}'
                                            class="btn btn-sm btn-info btn-icon"> <i class="fas fa-edit"></i> Show </a>

                                        <form action="{{ route('articles.destroy', $item->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit" class="btn btn-danger btn-sm confirm-delete">
                                                <i class="fas fa-trash"></i> Delete
                                            </button>
                                        </form>

                                    </div>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('library/selectric/public/jquery.selectric.min.js') }}"></script>
@endpush
