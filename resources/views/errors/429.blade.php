@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center mt-5">
            <div class="error-template">
                <h1>Oops!</h1>
                <h2>429 - Too Many Requests</h2>
                <div class="error-details mb-4">
                    Sorry, you have made too many requests recently. Please wait a moment before trying again.
                </div>
                <div class="error-actions">
                    <a href="{{ route('home') }}" class="btn btn-primary">
                        <i class="fas fa-home"></i> Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection