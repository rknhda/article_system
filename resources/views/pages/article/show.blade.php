@extends('layouts.app')

@section('title', 'Detail Article')

@push('style')
    <link rel="stylesheet" href="{{ asset('library/selectric/public/selectric.css') }}">
    <style>
        .article-meta {
            font-size: 14px;
            color: #6c757d;
        }
        .article-meta i {
            margin-right: 5px;
        }
        .article-image {
            max-height: 380px;
            object-fit: cover;
            border-bottom: 1px solid #eee;
        }
        .article-card {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0px 4px 12px rgba(0,0,0,0.08);
        }
    </style>
@endpush

@section('main')
    <div class="main-content">
        <section class="section">

            <div class="section-header">
                <h1>Article Detail</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item"><a href="{{ route('articles.index') }}">Article</a></div>
                    <div class="breadcrumb-item">Detail Article</div>
                </div>
            </div>

            <div class="section-body">
                <div class="row justify-content-center">
                    <div class="col-12 col-md-10 col-lg-8">

                        <div class="card article-card">

                            {{-- Image --}}
                            @if ($article->image)
                                <img src="{{ asset('storage/' . $article->image) }}"
                                     alt="{{ $article->title }}"
                                     class="card-img-top article-image">
                            @else
                                <img src="https://via.placeholder.com/800x380?text=No+Image"
                                     class="card-img-top article-image"
                                     alt="No Image">
                            @endif

                            <div class="card-body">

                                {{-- Title --}}
                                <h2 class="mb-3">{{ $article->title }}</h2>

                                {{-- Created At --}}
                                <p class="article-meta mb-4">
                                    <i class="fas fa-calendar"></i>
                                    Created on: {{ $article->created_at->format('d M Y, H:i') }}
                                </p>

                                {{-- Description --}}
                                <p style="font-size: 16px; line-height: 1.7;">
                                    {{ $article->description }}
                                </p>

                            </div>

                            <div class="card-footer d-flex justify-content-between align-items-center">

                                <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-primary">
                                    <i class="fas fa-edit"></i> Edit Article
                                </a>

                                <a href="{{ route('articles.index') }}" class="btn btn-light">
                                    <i class="fas fa-arrow-left"></i> Back
                                </a>

                            </div>

                        </div>

                    </div>
                </div>
            </div>

        </section>
    </div>
@endsection

@push('scripts')
@endpush
