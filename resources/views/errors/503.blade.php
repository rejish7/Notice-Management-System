@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center mt-5">
            <div class="error-template">
                <h1>Oops!</h1>
                <h2>503 - Service Unavailable</h2>
                <div class="error-details mb-4">
                    Sorry, we're currently performing maintenance. Please check back soon.
                </div>
                <div class="error-actions">
                    <a href="{{ route('home') }}" class="btn btn-primary">
                        <i class="fas fa-home"></i> Try Again
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection