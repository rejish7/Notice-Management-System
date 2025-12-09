@extends('frontend.layouts.app')

@section('content')
<div class="syllabus-page">
    <div class="container py-4">
        <div class="row">
            <div class="col-lg-9">
                <div class="content-area mb-4">
                    <div class="area-topic">
                        @if(isset($facultySlug) && $facultySlug && $syllabi->count() > 0)
                            @php
                                $facultyItem = $syllabi->first();
                            @endphp
                            <h2>{{ $facultyItem->faculty->name }} : Syllabus | {{ date('Y') }}</h2>
                        @else
                            <h2>Tribhuvan University : Syllabus | {{ date('Y') }}</h2>
                        @endif
                        <p>Access the latest course syllabus documents for all programs and faculties. Browse by faculty and semester below.</p>
                    </div>
                    
                    <!-- Faculty filter dropdown -->
                    @if($syllabi->count() > 0 && $syllabi->groupBy('faculty_id')->count() > 1)
                    <div class="faculty-filter mb-4">
                        <form action="{{ route('syllabus.index') }}" method="GET">
                            <div class="input-group">
                                <select name="faculty" class="form-select" id="facultySelect">
                                    <option value="">All Faculties</option>
                                    @foreach($syllabi->pluck('faculty.name', 'faculty.slug')->unique() as $slug => $name)
                                    <option value="{{ $slug }}" {{ isset($facultySlug) && $facultySlug == $slug ? 'selected' : '' }}>{{ $name }}</option>
                                    @endforeach
                                </select>
                                <button class="btn btn-primary" type="submit">Filter</button>
                            </div>
                        </form>
                    </div>
                    @endif

                    <!-- Syllabi content -->
                    @php
                        $groupedByFaculty = $syllabi->groupBy('faculty_id');
                    @endphp
                    
                    @foreach($groupedByFaculty as $facultyId => $facultySyllabi)
                    @php
                        $firstSyllabi = $facultySyllabi->first();
                        $facultyName = $firstSyllabi->faculty->name;
                        $facultySlug = $firstSyllabi->faculty->slug;
                        $syllabiBySemester = $facultySyllabi->groupBy('semester');
                    @endphp

                    <div class="faculty-section mb-4">
                        <!-- Show faculty name only if multiple faculties are displayed -->
                        @if($groupedByFaculty->count() > 1)
                        <h3 class="faculty-name">{{ $facultyName }}</h3>
                        @endif
                        
                        <!-- Display syllabi by semester in tables -->
                        @foreach($syllabiBySemester->sortKeys() as $semester => $semesterSyllabi)
                        <div class="semester-section mb-4">
                            <h3 class="semester-title">
                                @php
                                    $lastDigit = $semester % 10;
                                    $teen = ($semester % 100) >= 11 && ($semester % 100) <= 13;
                                    $suffix = $teen ? 'th' : 
                                             ($lastDigit === 1 ? 'st' : 
                                             ($lastDigit === 2 ? 'nd' : 
                                             ($lastDigit === 3 ? 'rd' : 'th')));
                                @endphp
                                {{ $semester }}{{ $suffix }} Semester
                            </h3>
                            
                            <table class="syllabus-table">
                                <thead>
                                    <tr>
                                        <th>S.N</th>
                                        <th>Code</th>
                                        <th>Course</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($semesterSyllabi as $index => $syllabusItem)
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>{{ $syllabusItem->subject->subject_code ?? 'N/A' }}</td>
                                        <td>
                                            @if($syllabusItem->document)
                                            <a href="{{ Storage::url($syllabusItem->document) }}" 
                                               target="_blank" 
                                               class="course-link" 
                                               download 
                                               title="Click to download syllabus">
                                                {{ $syllabusItem->subject->subject_name }}
                                                <span class="badge-year">{{ $syllabusItem->academic_year }}</span>
                                            </a>
                                            @else
                                            <span class="course-name">{{ $syllabusItem->subject->subject_name }}</span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endforeach
                    </div>
                    @endforeach

                    @if($syllabi->count() == 0)
                    <div class="alert alert-info">
                        <i class="fa-solid fa-info-circle me-2"></i> No syllabus found. Please select a different faculty or check back later.
                    </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-3">
                <div class="sidebar-ads">
                    @foreach($ads as $ad)
                    @if($ad->position === 'syllabus')
                    <figure class="mb-4">
                        <a href="{{ $ad->url }}" target="_blank">
                            <img src="{{ $ad->image_url }}" alt="{{ $ad->title }}" class="img-fluid">
                        </a>
                    </figure>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .syllabus-page {
        font-family: 'Arial', sans-serif;
        background: #f9f9f9;
    }
    
    .header-banner {
        background: #0d1b4c;
        color: #fff;
        padding: 10px;
        text-align: center;
    }
    
    .news-highlight {
        color: #f90;
        font-weight: bold;
        margin-right: 5px;
    }
    
    .content-area {
        background: #fff;
        padding: 20px;
        border-radius: 5px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    
    .area-topic h2 {
        color: #333;
        font-weight: 600;
        margin-bottom: 16px;
    }
    
    .faculty-name {
        color: #0d1b4c;
        font-weight: 600;
        border-bottom: 2px solid #0d1b4c;
        padding-bottom: 8px;
        margin-bottom: 20px;
    }
    
    .semester-title {
        color: #333;
        font-weight: 600;
        margin-bottom: 15px;
    }
    
    .syllabus-table {
        width: 100%;
        border-collapse: collapse;
        margin: 15px 0;
    }
    
    .syllabus-table th, .syllabus-table td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: left;
    }
    
    .syllabus-table th {
        background: #0d1b4c;
        color: #fff;
    }
    
    .syllabus-table tr:nth-child(even) {
        background-color: #f2f2f2;
    }
    
    .course-link {
        color: #007bff;
        text-decoration: none;
        display: block;
    }
    
    .course-link:hover {
        text-decoration: underline;
    }
    
    .course-name {
        display: block;
    }
    
    .badge-year {
        display: inline-block;
        background: #f2f2f2;
        color: #333;
        font-size: 12px;
        padding: 2px 6px;
        border-radius: 4px;
        margin-left: 8px;
    }
    
    .badge-unavailable {
        display: inline-block;
        background: #fff3cd;
        color: #856404;
        font-size: 12px;
        padding: 2px 6px;
        border-radius: 4px;
        margin-left: 8px;
    }
    
    .sidebar-ads img {
        width: 100%;
        border-radius: 5px;
        margin-bottom: 15px;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    
    .syllabus-footer {
        background: #eee;
        padding: 20px;
        text-align: center;
        font-size: 14px;
        margin-top: 30px;
    }
    
    .syllabus-footer p {
        margin-bottom: 8px;
    }
    
    .faculty-filter .form-select {
        border-radius: 4px 0 0 4px;
    }
    
    .faculty-filter .btn {
        background-color: #0d1b4c;
        border-color: #0d1b4c;
        border-radius: 0 4px 4px 0;
    }
    
    .faculty-filter .btn:hover {
        background-color: #0a1438;
    }
    
    @media (max-width: 768px) {
        .sidebar-ads {
            margin-top: 30px;
        }
    }
</style>
@endsection