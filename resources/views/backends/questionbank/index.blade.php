@extends('backends.layouts.app')
@section('title', 'Question Bank')

@section('content')
<div class="container-fluid px-4">
    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <i class="fas fa-book me-1"></i>
                    Question Papers
                </div>
                <a href="{{ route('admin.question-bank.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus me-1"></i> Add New Question Paper
                </a>
            </div>
        </div>
        <div class="card-body">
            <!-- Session Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <!-- Question Bank Table -->
            <div class="table-responsive">
            <table class="table table-striped table-hover">
            <thead>
                        <tr>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Subject</th>
                            <th>Faculty</th>
                            <th>Exam Type</th>
                            <th>Year</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($questionBanks as $questionBank)
                            <tr>
                                <td>{{ Str::limit($questionBank->title, 40) }}</td>
                                <td><code>{{ Str::limit($questionBank->slug, 30) }}</code></td>
                                <td>{{ $questionBank->subject ? $questionBank->subject->subject_name : 'N/A' }}</td>
                                <td>{{ $questionBank->faculty ? $questionBank->faculty->name : 'N/A' }}</td>
                                <td>{{ $questionBank->exam_type }}</td>
                                <td>{{ $questionBank->exam_year }}</td>
                                
                                <td>
                                    <span class="badge bg-{{ $questionBank->status ? 'success' : 'warning' }}">
                                        {{ $questionBank->status ? 'Active' : 'Draft' }}
                                    </span>
                                </td>
                                <td>
                                        <a href="{{ route('admin.question-bank.show', $questionBank) }}" class="btn btn-info btn-sm">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.question-bank.edit', $questionBank) }}" class="btn btn-primary btn-sm">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form action="{{ route('admin.question-bank.destroy', $questionBank) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure you want to delete this question paper?')">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center">No question papers found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            
        </div>
    </div>
</div>
@endsection