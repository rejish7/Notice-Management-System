@extends('backends.layouts.app')

@section('title', 'View Advertisement')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0">View Advertisement</h5>
                    <div>
                        <a href="{{ route('admin.ads.edit', $ad) }}" class="btn btn-primary btn-sm me-2">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="{{ route('admin.ads.index') }}" class="btn btn-secondary btn-sm">
                            <i class="bi bi-arrow-left"></i> Back to Ads
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <table class="table table-bordered">
                                <tr>
                                    <th style="width: 200px;">Title</th>
                                    <td>{{ $ad->title }}</td>
                                </tr>
                                <tr>
                                    <th>Position</th>
                                    <td>{{ ucfirst($ad->position) }}</td>
                                </tr>
                                <tr>
                                    <th>URL</th>
                                    <td>
                                        <a href="{{ $ad->url }}" target="_blank">{{ $ad->url }}</a>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Start Date</th>
                                    <td>{{ $ad->start_date }}</td>
                                </tr>
                                <tr>
                                    <th>End Date</th>
                                    <td>{{ $ad->end_date ?? 'No end date set' }}</td>
                                </tr>
                                <tr>
                                    <th>Display Order</th>
                                    <td>{{ $ad->display_order }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>
                                        <span class="badge bg-{{ $ad->is_active ? 'success' : 'danger' }}">
                                            {{ $ad->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Created At</th>
                                    <td>{{ $ad->created_at->format('F d, Y H:i:s') }}</td>
                                </tr>
                                <tr>
                                    <th>Last Updated</th>
                                    <td>{{ $ad->updated_at->format('F d, Y H:i:s') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-4">
                            @if($ad->image)
                                <div class="card">
                                    <div class="card-header">
                                        <h6 class="m-0">Advertisement Image</h6>
                                    </div>
                                    <div class="card-body text-center">
                                        <img src="{{ Storage::url($ad->image) }}" alt="{{ $ad->title }}" class="img-fluid rounded">
                                    </div>
                                </div>
                            @else
                                <div class="alert alert-info">
                                    No image uploaded for this advertisement.
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection