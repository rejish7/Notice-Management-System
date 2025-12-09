@extends('frontend.layouts.app')

@section('content')
    <div class="privacy-policy-page">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-md-10 col-lg-8">
                    <div class="card shadow-sm border-0">
                        <div class="card-body p-4 p-md-5">
                            <h1 class="mb-4 text-center text-primary">{{ $policy['title'] }}</h1>
                            
                            <p class="text-muted text-center mb-4">
                                Last updated: {{ \Carbon\Carbon::parse($policy['last_updated'])->format('F j, Y') }}
                            </p>
                            
                            <div class="content policy-content">
                                @foreach($policy['content'] as $section => $content)
                                    <h2>{{ $section }}</h2>
                                    
                                    @if(is_array($content))
                                        @if($content['type'] === 'list')
                                            <ul>
                                                @foreach($content['content'] as $item)
                                                    <li>{{ $item }}</li>
                                                @endforeach
                                            </ul>
                                        @elseif($content['type'] === 'ordered')
                                            <ol>
                                                @foreach($content['content'] as $item)
                                                    <li>{{ $item }}</li>
                                                @endforeach
                                            </ol>
                                        @endif
                                    @else
                                        <p>{{ $content }}</p>
                                    @endif
                                @endforeach
                            </div>
                            
                            <div class="text-center mt-5">
                                <a href="{{ url()->previous() }}" class="btn btn-outline-primary">
                                    <i class="fas fa-arrow-left me-2"></i> Back
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

