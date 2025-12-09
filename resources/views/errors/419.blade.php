@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center mt-5">
            <div class="error-template">
                <h1>Oops!</h1>
                <h2>419 - Page Expired</h2>
                <div class="error-details mb-4">
                    Sorry, your session has expired. Please refresh and try again.
                </div>
                <div class="error-actions">
                    <a href="{{ url()->previous() }}" class="btn btn-primary mr-2">
                        <i class="fas fa-sync"></i> Refresh
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-home"></i> Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection