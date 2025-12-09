@extends('frontend.layouts.app')

@section('content')
<div class="syllabus-details-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <!-- Breadcrumb -->

                        <!-- Syllabus Header -->
                        <div class="syllabus-header mb-4">
                            <h1 class="h3 mb-3">{{ $syllabus->subject->subject_name }}</h1>
                            <div class="d-flex flex-wrap gap-4 text-muted mb-3">
                                @if($syllabus->faculty)
                                    <div><i class="fas fa-university me-2"></i> {{ $syllabus->faculty->name }}</div>
                                @endif
                                <div><i class="fas fa-book me-2"></i> Semester {{ $syllabus->semester }}</div>
                                <div><i class="fas fa-calendar me-2"></i> {{ $syllabus->academic_year }}</div>
                                <div><i class="fas fa-clock me-2"></i> Last Updated: {{ $syllabus->updated_at->format('M d, Y') }}</div>
                            </div>
                            @if($syllabus->document)
                                <a href="{{ Storage::url($syllabus->document) }}" download class="btn btn-primary">
                                    <i class="fas fa-download me-2"></i> Download Syllabus
                                </a>
                            @endif
                        </div>

        

                        <!-- Course Description -->
                        @if($syllabus->description)
                        <div class="course-description mb-4">
                            <h4 class="mb-3">Syllabus Description</h4>
                            <div class="p-4 bg-white border rounded">
                                {!! (strip_tags($syllabus->description)) !!}
                            </div>
                        </div>
                        @endif                       
                        

                        
        

                        
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-lg-3">

                

                <!-- Advertisements -->
                @foreach($ads->where('position', 'syllabus') as $ad)
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-2">
                            <img src="{{ Storage::url($ad->image) }}" alt="Advertisement" class="img-fluid rounded">
                            @if($ad->url)
                                <a href="{{ $ad->url }}" target="_blank" class="stretched-link"></a>
                            @endif
                        </div>
                    </div>
                @endforeach            </div>
        </div>
    </div>
</div>
@endsection