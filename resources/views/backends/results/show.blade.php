@extends('backends.layouts.app')

@section('title', $result->title)

@section('content')
<div class="container-fluid px-4">
    <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <i class="fas fa-graduation-cap me-1"></i>
                Result Details
            </div>
            <div>
                <a href="{{ route('admin.results.edit', $result) }}" class="btn btn-primary btn-sm me-2">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('admin.results.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Back to List
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8">
                    <h2>{{ $result->title }}</h2>
                    
                    <div class="d-flex gap-3 text-muted mb-3">
                        @if($result->faculty)
                        <div>
                            <i class="fas fa-university"></i> 
                            {{ $result->faculty->name }}
                        </div>
                        @endif
                        <div>
                            <i class="fas fa-calendar"></i> 
                            Result Date: {{ $result->result_date ? date('M d, Y', strtotime($result->result_date)) : 'N/A' }}
                        </div>
                        <div>
                            <i class="fas fa-clock"></i> 
                            Created: {{ $result->created_at->format('M d, Y') }}
                        </div>
                    </div>
                    
                    @if($result->description)
                    <div class="mt-4">
                        <h5>Description</h5>
                        <div class="p-3 bg-light rounded">
                            {!! $result->description !!}
                        </div>
                    </div>
                    @endif
                    
                    <div class="mt-4">
                        <div class="row">
                            @if($result->document)
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="m-0">Result Document</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <a href="{{ Storage::url($result->document) }}" target="_blank" class="btn btn-primary">
                                            <i class="fas fa-file-download"></i> View Document
                                        </a>
                                        <a href="{{ Storage::url($result->document) }}" download class="btn btn-outline-primary ms-2">
                                            <i class="fas fa-download"></i> Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endif
                            
                            @if($result->external_url)
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="m-0">External Link</h5>
                                    </div>
                                    <div class="card-body text-center">
                                        <a href="{{ $result->external_url }}" target="_blank" class="btn btn-primary">
                                            <i class="fas fa-external-link-alt"></i> Visit External Link
                                        </a>
                                    </div>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card mb-3">
                        <div class="card-header">
                            <h5 class="m-0">Result Information</h5>
                        </div>
                        <div class="card-body">
                            <table class="table">
                                <tr>
                                    <th>Status:</th>
                                    <td>
                                        @if($result->status)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-warning">Inactive</span>
                                        @endif
                                    </td>
                                </tr>
                                
                                <tr>
                                    <th>Year:</th>
                                    <td>{{ $result->year }}</td>
                                </tr>
                                @if($result->semester)
                                <tr>
                                    <th>Semester:</th>
                                    <td>{{ $result->semester }}</td>
                                </tr>
                                @endif
                                @if($result->exam_type)
                                <tr>
                                    <th>Exam Type:</th>
                                    <td>{{ $result->exam_type }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <th>Created At:</th>
                                    <td>{{ $result->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th>Last Updated:</th>
                                    <td>{{ $result->updated_at->format('M d, Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <form action="{{ route('admin.results.destroy', $result) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this result?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Delete Result
                </button>
            </form>
        </div>
    </div>
</div>
@endsection