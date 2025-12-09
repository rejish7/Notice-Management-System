@extends('frontend.layouts.app')
@section('title', 'Advertise With Us')
@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-header bg-gradient-primary text-black py-4">
                    <h3 class="mb-0 text-center font-weight-bold">Advertise With Us</h3>
                </div>
                <div class="card-body p-4">
                    <div class="mb-4 bg-light p-4 rounded">
                        <h5 class="text-primary font-weight-bold">Why Advertise With Us?</h5>
                        <ul class="list-unstyled mt-3">
                            <li class="mb-2"><i class="fas fa-check-circle text-success mr-2"></i> Reach targeted audience</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success mr-2"></i> Competitive pricing</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success mr-2"></i> Multiple ad placement options</li>
                            <li class="mb-2"><i class="fas fa-check-circle text-success mr-2"></i> Detailed analytics and reporting</li>
                        </ul>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert">×</button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show">
                            {{ session('error') }}
                            <button type="button" class="close" data-dismiss="alert">×</button>
                        </div>
                    @endif

                    <form action="{{ route('advertise.submit') }}" method="POST" class="needs-validation">
                        @csrf
                        <div class="form-group mb-4">
                            <label for="name" class="font-weight-bold">Full Name</label>
                            <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Enter your full name" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label for="email" class="font-weight-bold">Email Address</label>
                            <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email address" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label for="phone" class="font-weight-bold">Phone Number</label>
                            <input type="tel" class="form-control form-control-lg @error('phone') is-invalid @enderror" id="phone" name="phone" value="{{ old('phone') }}" placeholder="Enter your phone number" required>
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-4">
                            <label for="message" class="font-weight-bold">Message</label>
                            <textarea class="form-control form-control-lg @error('message') is-invalid @enderror" id="message" name="message" rows="4" placeholder="Enter your message" required>{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg btn-block py-3 text-uppercase font-weight-bold">Submit Inquiry</button>
                    </form>
                </div>
            </div>

            <div class="card mt-4 shadow-lg border-0 rounded-lg">
                <div class="card-body p-4">
                    <h5 class="text-primary font-weight-bold mb-4">Contact Information</h5>
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-envelope text-primary mr-3 fa-lg"></i>
                        <span>{{ $site_email }}</span>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-phone text-primary mr-3 fa-lg"></i>
                        <span>{{ $site_phone }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection