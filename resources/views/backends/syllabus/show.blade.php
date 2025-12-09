@extends('backends.layouts.app')

@section('title', "Syllabus")

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0">Syllabus Details</h5>
                    <div>
                        <a href="{{ route('admin.syllabus.edit', $syllabu->slug) }}" class="btn btn-primary btn-sm me-2">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="{{ route('admin.syllabus.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Back to Syllabus
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h2>{{ $syllabu->subject->subject_name ?? 'Subject Name Not Available' }}</h2>
                            
                            @if($syllabu->description)
                            <div class="mt-4">
                                <h5>Course Description</h5>
                                <div class="p-3 bg-light rounded border">
                                    {!! $syllabu->description !!}
                                </div>
                            </div>
                            @endif
                            
                            @if($syllabu->document)
                            <div class="mt-4">
                                <h5>Syllabus Document</h5>
                                <div class="p-3 bg-light rounded border">
                                    <a href="{{ Storage::url($syllabu->document_url) }}" target="_blank" class="btn btn-primary">
                                        <i class="bi bi-file-earmark-pdf"></i> View Complete Syllabus
                                    </a>
                                    <a href="{{ Storage ::url($syllabu->document) }}" download class="btn btn-outline-primary ms-2">
                                        <i class="bi bi-download"></i> Download
                                    </a>
                                </div>
                            </div>
                            @endif
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="m-0">Course Information</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table">
                                        <tr>
                                            <th>Faculty:</th>
                                            <td>{{ $syllabu->faculty->name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Subject:</th>
                                            <td>{{ $syllabu->subject->subject_name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>University:</th>
                                            <td>{{ $syllabu->university_name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Semester:</th>
                                            <td>{{ $syllabu->semester }}</td>
                                        </tr>
                                        <tr>
                                            <th>Academic Year:</th>
                                            <td>{{ $syllabu->academic_year }}</td>
                                        </tr>
                                        <tr>
                                            <th>Status:</th>
                                            <td>{{ $syllabu->is_active ? 'Active' : 'Inactive' }}</td>
                                        </tr>
                                        
                                        <tr>
                                            <th>Created:</th>
                                            <td>{{ $syllabu->created_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Last Updated:</th>
                                            <td>{{ $syllabu->updated_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('admin.syllabus.destroy', $syllabu->slug) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this syllabus?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Delete Syllabus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection