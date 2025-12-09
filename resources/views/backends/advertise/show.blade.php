@extends('backends.layouts.app')

@section('title', 'Advertisement Details')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="card-title">Advertisement Details</h3>
                        <div>
                            <a href="{{ route('admin.advertise.edit', $advertise->id) }}" class="btn btn-primary btn-sm me-2">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                            <a href="{{ route('admin.advertise.index') }}" class="btn btn-secondary btn-sm">
                                <i class="fas fa-arrow-left"></i> Back to List
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th style="width: 200px;">Name</th>
                                <td>{{ $advertise->name }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $advertise->email }}</td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td>{{ $advertise->phone }}</td>
                            </tr>
                            <tr>
                                <th>Message</th>
                                <td>{{ $advertise->message }}</td>
                            </tr>
                            <tr>
                                <th>Submitted At</th>
                                <td>{{ $advertise->created_at->format('F d, Y h:i A') }}</td>
                            </tr>
                            <tr>
                                <th>Last Updated</th>
                                <td>{{ $advertise->updated_at->format('F d, Y h:i A') }}</td>
                            </tr>
                        </table>
                    </div>

                    <div class="mt-3">
                        <form action="{{ route('admin.advertise.destroy', $advertise->id) }}" 
                              method="POST" class="d-inline" 
                              onsubmit="return confirm('Are you sure you want to delete this advertisement?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection