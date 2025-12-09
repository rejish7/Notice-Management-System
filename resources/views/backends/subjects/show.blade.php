@extends('backends.layouts.app')

@section('title', $subject->subject_name)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0">Subject Details</h5>
                    <div>
                        <a href="{{ route('admin.subjects.edit', $subject) }}" class="btn btn-primary btn-sm me-2">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="{{ route('admin.subjects.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Back to Subjects
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h2>{{ $subject->subject_name }}</h2>
                            <p class="text-muted">Code: {{ $subject->subject_code }}</p>
                            
                            <div class="mt-4">
                                <h5>Description</h5>
                                <div class="p-3 bg-white rounded border">
                                    {!! $subject->description ?? 'No description available' !!}
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="m-0">Subject Information</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table">
                                        <tr>
                                            <th>Faculty:</th>
                                            <td>{{ $subject->faculty->name ?? 'N/A' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Semester:</th>
                                            <td>{{ $subject->semester }}</td>
                                        </tr>
                                        <tr>
                                            <th>Credits:</th>
                                            <td>{{ $subject->credits }}</td>
                                        </tr>
                                        <tr>
                                            <th>Created:</th>
                                            <td>{{ $subject->created_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Last Updated:</th>
                                            <td>{{ $subject->updated_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            
                            @if(isset($subject->syllabus) && count($subject->syllabus) > 0)
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="m-0">Related Syllabus</h6>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-group">
                                            @foreach($subject->syllabus as $syllabus)
                                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                                    {{ $syllabus->course_code }} - {{ $syllabus->academic_year }}
                                                    <a href="{{ route('admin.syllabus.edit', $syllabus->id) }}" class="btn btn-sm btn-outline-primary">
                                                        <i class="bi bi-arrow-right"></i>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('admin.subjects.destroy', $subject->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this subject?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Delete Subject
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 