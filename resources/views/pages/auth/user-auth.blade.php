@extends('layouts.app')

@section('title', 'Profile')

@push('style')
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="{{ asset('library/summernote/dist/summernote-bs4.css') }}">
    <link rel="stylesheet" href="{{ asset('library/bootstrap-social/assets/css/bootstrap.css') }}">
@endpush

@section('main')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>Profile</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
                    <div class="breadcrumb-item">Profile</div>
                </div>
            </div>
            <div class="section-body">
                <h2 class="section-title">Hi, Ujang!</h2>
                <p class="section-lead">
                    Change information about yourself on this page.
                </p>

                <div class="row mt-sm-4">
                    <div class="container mt-5">
                        <div id="card-view" class="card shadow-sm rounded-3 p-4" style="max-width: 950px; margin:auto;">
                            <div class="d-flex align-items-center mb-4">
                                <img src="{{ $user->image ? asset('storage/avatars/' . $user->image) : asset('img/avatar/avatar-1.png') }}"
                                    alt="Profile" class="rounded-circle me-3"
                                    style="width:80px; height:80px; object-fit:cover;">
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Email</label>
                                    <input type="text" readonly class="form-control-plaintext"
                                        value="{{ $user->email }}">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nama</label>
                                    <input type="text" readonly class="form-control-plaintext"
                                        value="{{ $user->name ?? '-' }}">
                                </div>
                            </div>
                        </div>                       
                    </div>
                </div>

            </div>
    </div>
    </div>
    </section>
    </div>
@endsection

@push('scripts')
    <!-- JS Libraies -->
    <script src="{{ asset('library/summernote/dist/summernote-bs4.js') }}"></script>
   
</script>

@endpush
