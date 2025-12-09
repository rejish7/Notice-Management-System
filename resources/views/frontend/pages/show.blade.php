@extends('frontend.layouts.app')

@section('title', $page->title)
@section('meta_description', $page->meta_description)
@section('meta_keywords', $page->meta_keywords)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            @if($page->featured_image)
                <div class="featured-image mb-4">
                    <img src="{{ Storage::url($page->featured_image) }}" class="img-fluid rounded" alt="{{ $page->title }}">
                </div>
            @endif

            <h1 class="mb-4">{{ $page->title }}</h1>

            <div class="content">
                {!! $page->content !!}
            </div>
        </div>
    </div>
</div>
@endsection