@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="alert alert-danger">
            <h1>500 Server Error</h1>
            <p>Something went wrong on our end. We've been notified and are working on it.</p>
            @if(config('app.debug'))
                <div class="mt-3">
                    <strong>Debug Information:</strong>
                    @if(isset($exception))
                        <p>{{ $exception->getMessage() }}</p>
                    @endif
                </div>
            @endif
            <div class="mt-4">
                <a href="{{ route('home') }}" class="btn btn-primary">Return to Homepage</a>
            </div>
        </div>
    </div>
@endsection