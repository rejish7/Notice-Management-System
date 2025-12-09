@extends('backends.layouts.app')

@section('title', $faculty->name)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0">Faculty Details</h5>
                    <div>
                        <a href="{{ route('admin.faculties.edit', $faculty) }}" class="btn btn-primary btn-sm me-2">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="{{ route('admin.faculties.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Back to Faculties
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h2>{{ $faculty->name }}</h2>
                            <div class="mt-4">
                                <h5>Faculty Image</h5>
                                @if($faculty->logo)
                                    <img src="{{ $faculty->logo_url }}" alt="{{ $faculty->name }}" class="img-fluid rounded">
                                @else
                                    <p>No image available</p>
                                @endif
                            </div>
                            
                            <div class="mt-4">
                                <h5>Description</h5>
                                <div class="p-3 bg-light rounded border">
                                    {{ strip_tags($faculty->description) ?? 'No description available' }}
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="m-0">Faculty Information</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table">
                                        <tr>
                                            <th>Status:</th>
                                            <td>
                                                @if($faculty->status)
                                                    <span class="badge bg-success">Active</span>
                                                @else
                                                    <span class="badge bg-danger">Inactive</span>
                                                @endif
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Slug:</th>
                                            <td>{{ $faculty->slug }}</td>
                                        </tr>
                                        
                                        <tr>
                                            <th>Created:</th>
                                            <td>{{ $faculty->created_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Last Updated:</th>
                                            <td>{{ $faculty->updated_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            @if(isset($faculty->subjects) && count($faculty->subjects) > 0)
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="m-0">Related Subjects</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="list-group">
                                            @foreach($faculty->subjects as $subject)
                                                <a href="{{ route('admin.subjects.show', $subject->id) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                                                    {{ $subject->subject_name }}
                                                    <span class="badge bg-primary rounded-pill">{{ $subject->subject_code }}</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('admin.faculties.destroy', $faculty) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this faculty? This will also delete all related data.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Delete Faculty
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 