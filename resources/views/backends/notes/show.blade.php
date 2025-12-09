@extends('backends.layouts.app')

@section('title', $note->title)

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0">Note Details</h5>
                    <div>
                        <a href="{{ route('admin.notes.edit', $note) }}" class="btn btn-primary btn-sm me-2">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="{{ route('admin.notes.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Back to Notes
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <h2>{{ $note->title }}</h2>
                            
                            <div class="d-flex gap-3 text-muted mb-3">
                                @if($note->faculty)
                                <div>
                                    <i class="bi bi-buildings"></i> 
                                    {{ $note->faculty->name }}
                                </div>
                                @endif
                                @if($note->subject)
                                <div>
                                    <i class="bi bi-book"></i> 
                                    {{ $note->subject->name }}
                                </div>
                                @endif
                                <div>
                                    <i class="bi bi-person"></i> 
                                    {{ $note->author }}
                                </div>
                                <div>
                                    <i class="bi bi-calendar"></i> 
                                    {{ $note->year }}
                                </div>
                                <div>
                                    <i class="bi bi-layers"></i> 
                                    Semester {{ $note->semester }}
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <h5>Description</h5>
                                <div class="p-3 bg-light rounded border">
                                    {!! $note->description !!}
                                </div>
                            </div>

                            <div class="mt-4">
                                <h5>Content</h5>
                                <div class="p-3 bg-light rounded border">
                                    {!! $note->content !!}
                                </div>
                            </div>
                            
                            @if($note->document)
                            <div class="mt-4">
                                <h5>Document</h5>
                                <div class="p-3 bg-light rounded border">
                                    <a href="{{ Storage::url($note->document) }}" target="_blank" class="btn btn-outline-primary">
                                        <i class="bi bi-file-earmark-arrow-down"></i>
                                        Download Document
                                    </a>
                                </div>
                            </div>
                            @endif
                        </div>
                        
                        <div class="col-md-4">
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h6 class="m-0">Note Information</h6>
                                </div>
                                <div class="card-body">
                                    <table class="table">
                                        <tr>
                                            <th>Status:</th>
                                            <td>
                                                @if($note->status)
                                                    <span class="badge bg-success">Published</span>
                                                @else
                                                    <span class="badge bg-warning">Draft</span>
                                                @endif
                                            </td>
                                        </tr>
                                        
                                        <tr>
                                            <th>Created:</th>
                                            <td>{{ $note->created_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Last Updated:</th>
                                            <td>{{ $note->updated_at->format('M d, Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <form action="{{ route('admin.notes.destroy', $note) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this note?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash"></i> Delete Note
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection