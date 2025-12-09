@extends('backends.layouts.app')

@section('title', 'Manage Advertisements')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Advertisement Requests</h3>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Message</th>
                                    <th>Submitted At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($advertises as $advertise)
                                    <tr>
                                        <td>{{ $advertise->id }}</td>
                                        <td>{{ $advertise->name }}</td>
                                        <td>{{ $advertise->email }}</td>
                                        <td>{{ $advertise->phone }}</td>
                                        <td>{{ Str::limit($advertise->message, 50) }}</td>
                                        <td>{{ $advertise->created_at->format('M d, Y h:i A') }}</td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('admin.advertise.show', $advertise->id) }}" 
                                                   class="btn btn-info btn-sm" title="View">
                                                   <i class="bi bi-eye"></i>
                                                </a>
                                                <a href="{{ route('admin.advertise.edit', $advertise->id) }}" 
                                                   class="btn btn-primary btn-sm" title="Edit">
                                                   <i class="bi bi-pencil"></i>
                                                </a>
                                                <form action="{{ route('admin.advertise.destroy', $advertise->id) }}" 
                                                      method="POST" class="d-inline" 
                                                      onsubmit="return confirm('Are you sure you want to delete this advertisement?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger btn-sm" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No advertisements found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        {{ $advertises->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection