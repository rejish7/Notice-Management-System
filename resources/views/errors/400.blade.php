@extends('frontend.layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8 text-center mt-5">
            <div class="error-template">
                <h1>Oops!</h1>
                <h2>400 - Bad Request</h2>
                <div class="error-details mb-4">
                    @if(isset($exception) && $exception->getMessage())
                        {{ $exception->getMessage() }}
                    @else
                        Sorry, your request could not be processed due to malformed syntax.
                    @endif
                </div>
                <div class="error-actions">
                    <a href="{{ route('login') }}" class="btn btn-primary mr-2">
                        <i class="fas fa-home"></i> Back to login
                    </a>
                    <a href="{{ url()->previous() }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Go Back
                    </a>
                </div>
                @if(config('app.debug') && isset($exception))
                <div class="mt-4 text-left p-3 bg-light rounded">
                    <strong>Debug Information:</strong>
                    <p class="mt-2">{{ $exception->getMessage() }}</p>
                    <small class="text-muted">Request URL: {{ request()->fullUrl() }}</small>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection