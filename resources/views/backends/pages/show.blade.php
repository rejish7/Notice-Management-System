@extends('backends.layouts.app')

@section('title', $page->title)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0">Page Details</h5>
                    <div>
                        <a href="{{ route('admin.pages.edit', $page->id) }}" class="btn btn-primary btn-sm me-2">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Back to Pages
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h2>{{ $page->title }}</h2>
                            <div class="mb-4">
                                {!! $page->content !!}
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="m-0">Page Information</h6>
                                </div>
                                <div class="card-body">
                                    <ul class="list-group list-group-flush">
                                        <li class="list-group-item d-flex justify-content-between">
                                            <strong>Status:</strong>
                                            <span class="badge bg-{{ $page->status ? 'success' : 'warning' }}">
                                                {{ $page->status ? 'Published' : 'Draft' }}
                                            </span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between">
                                            <strong>Show in Menu:</strong>
                                            <span class="badge bg-{{ $page->show_in_menu ? 'success' : 'secondary' }}">
                                                {{ $page->show_in_menu ? 'Yes' : 'No' }}
                                            </span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between">
                                            <strong>Display Order:</strong>
                                            <span>{{ $page->display_order }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between">
                                            <strong>Created:</strong>
                                            <span>{{ $page->created_at->format('M d, Y') }}</span>
                                        </li>
                                        <li class="list-group-item d-flex justify-content-between">
                                            <strong>Last Updated:</strong>
                                            <span>{{ $page->updated_at->format('M d, Y H:i') }}</span>
                                        </li>
                                    </ul>
                                </div>
                            </div>

                            @if($page->featured_image)
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="m-0">Featured Image</h6>
                                </div>
                                <div class="card-body">
                                    <img src="{{ Storage::url($page->featured_image) }}" class="img-fluid rounded" alt="{{ $page->title }}">
                                </div>
                            </div>
                            @endif

                            <div class="card">
                                <div class="card-header">
                                    <h6 class="m-0">SEO Information</h6>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <label class="form-label text-muted">Meta Description</label>
                                        <p class="small">{{ $page->meta_description ?: 'No meta description set' }}</p>
                                    </div>
                                    <div class="mb-0">
                                        <label class="form-label text-muted">Meta Keywords</label>
                                        <p class="small">{{ $page->meta_keywords ?: 'No meta keywords set' }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection