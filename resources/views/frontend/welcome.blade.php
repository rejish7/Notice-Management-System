@extends('frontend.layouts.app')

@section('content')
<div class="casual">
    <div class="container">
        <div class="row gy-4">
            <div class="casual-left col-lg-9">
                <div class="area">
                    <div class="area-topic">
                        <h2>Welcome To {{ $settings['site_name']?? '' }}</h2>
                    </div>
                    <div class="area-content GreyArea">
                        <p>{!! $settings['site_description'] ?? ''!!}</p>
                    </div>
                </div>
                <div class="row gy-4">
                    @foreach($resourceButtons as $button)
                    <div class="col-lg-6 col-md-12">
                        <button type="button" class="product" data-bs-toggle="modal" data-bs-target="#{{ $button['id'] }}">
                            <i class="{{ $button['icon'] }}"></i>
                            <h3>{{ $button['title'] }}</h3>
                            <p>{{ $button['description'] }}</p>
                        </button>
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="casual-right col-lg-3">
                @foreach($ads as $ad)
                @if($ad->position === 'sidebar1')
                <figure>
                    <a href="{{ $ad->url }}" target="_blank">
                        <img src="{{ $ad->image_url }}" alt="{{ $ad->title }}">
                    </a>
                </figure>
                @endif
                @endforeach

                @foreach($ads as $ad)
                @if($ad->position === 'sidebar2')
                <figure>
                    <a href="{{ $ad->url }}" target="_blank">
                        <img src="{{ $ad->image_url }}" alt="{{ $ad->title }}">
                    </a>
                </figure>
                @endif
                @endforeach

                @foreach($ads as $ad)
                @if($ad->position === 'sidebar3')
                <figure>
                    <a href="{{ $ad->url }}" target="_blank">
                        <img src="{{ $ad->image_url }}" alt="{{ $ad->title }}">
                    </a>
                </figure>
                @endif
                @endforeach

            </div>
        </div>
    </div>
</div>

<!-- Question Bank Modal -->
<div class="modal modal-lg popupmodal fade" id="questionbankmodal" tabindex="-1" aria-labelledby="questionbankmodalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="close-btn">
                <button type="button" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button>
            </div>
            <div class="modal-body">
                <div class="row gy-4">
                    <div class="col-lg-8">
                        <div class="popup-left">
                            <div class="area">
                                <div class="area-topic">
                                    <h2>Tribhuvan University : Question Banks</h2>
                                </div>
                                <div class="area-content GreyArea">
                                    <p>Access our comprehensive collection of previous year questions and study materials.</p>
                                </div>
                            </div>
                            <div class="popup-content">
                                <form id="searchForm" method="GET" action="{{ route('question-bank.index') }}">
                                    <select name="faculty" id="facultySelect" required>
                                        <option disabled selected>Faculty</option>
                                        @foreach($faculties as $faculty)
                                        <option value="{{ $faculty->slug }}">{{ $faculty->name }}</option>
                                        @endforeach
                                    </select>
                                    <select name="semester" required>
                                        <option value="" disabled selected>Semester</option>
                                        @for($i = 1; $i <= 8; $i++)
                                            <option value="{{ $i }}">
                                            @if($i == 1)
                                            {{ $i }}st Semester
                                            @elseif($i == 2)
                                            {{ $i }}nd Semester
                                            @elseif($i == 3)
                                            {{ $i }}rd Semester
                                            @else
                                            {{ $i }}th Semester
                                            @endif
                                            </option>
                                            @endfor
                                    </select>
                                    <select name="subject" id="subjectSelect" required>
                                        <option disabled selected>Subject</option>
                                    </select>
                                    <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                                </form>

                                <script>
                                    document.getElementById('facultySelect').addEventListener('change', function() {
                                        let facultySlug = this.value;
                                        fetch(`/api/subjects/${facultySlug}`)
                                            .then(response => response.json())
                                            .then(data => {
                                                let subjectSelect = document.getElementById('subjectSelect');
                                                subjectSelect.innerHTML = '<option disabled selected>Subject</option>';
                                                data.forEach(subject => {
                                                    let selected = "{{ request('subject') }}" == subject.slug ? 'selected' : '';
                                                    subjectSelect.innerHTML += `<option value="${subject.slug}" ${selected}>${subject.subject_name}</option>`;
                                                });
                                            });
                                    });
                                    // Trigger faculty change if it's preselected
                                    if (document.getElementById('facultySelect').value) {
                                        document.getElementById('facultySelect').dispatchEvent(new Event('change'));
                                    }
                                </script>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="popup-right">
                            <figure>
                            @php
                            $qnAd = $ads->where('position', 'questionbank')->first();
                            @endphp
                                @if($qnAd)
                                <figure>
                                    <a href="{{ $qnAd->url }}" target="_blank">
                                        <img src="{{ $qnAd->image_url }}" alt="{{ $qnAd->title }}">
                                    </a>
                                </figure>
                                @endif
                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Syllabus Modal -->
<div class="modal modal-lg popupmodal fade" id="syllabusmodal" tabindex="-1" aria-labelledby="syllabusmodalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="close-btn">
                <button type="button" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button>
            </div>
            <div class="modal-body">
                <div class="row gy-4">
                    <div class="col-lg-8">
                        <div class="popup-left">
                            <div class="area">
                                <div class="area-topic">
                                    <h2>Tribhuvan University : Syllabus</h2>
                                </div>
                                <div class="area-content GreyArea">
                                    <p>Download the latest course syllabus for all programs and faculties.</p>
                                </div>
                            </div>
                            <div class="popup-content">                                    
                                @foreach($facultiesWithSyllabus as $faculty)
                                    <a href="{{ route('syllabus.index', ['faculty' => $faculty->slug]) }}" class="faculty-item">
                                    <li>{{ $faculty->name }}</li>
                                    </a>
                                    @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="popup-right">
                            <figure>
                            @php
                            $syllabusAd = $ads->where('position', 'syllabus')->first();
                            @endphp
                                @if($syllabusAd)
                                <figure>
                                    <a href="{{ $syllabusAd->url }}" target="_blank">
                                        <img src="{{ $syllabusAd->image_url }}" alt="{{ $syllabusAd->title }}">
                                    </a>
                                </figure>
                                @endif
                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Notes Modal -->
<div class="modal modal-lg popupmodal fade" id="notesmodal" tabindex="-1" aria-labelledby="notesmodalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="close-btn">
                <button type="button" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button>
            </div>
            <div class="modal-body">
                <div class="row gy-4">
                    <div class="col-lg-8">
                        <div class="popup-left">
                            <div class="area">
                                <div class="area-topic">
                                    <h2>Tribhuvan University : Notes</h2>
                                </div>
                                <div class="area-content GreyArea">
                                    <p>Access subject notes and study materials for your courses.</p>
                                </div>
                            </div>
                            <div class="popup-content">
                                <form action="{{ route('notes.index') }}" method="GET" id="noteSearchForm">
                                    <select name="faculty" id="notesFacultySelect" required>
                                        <option disabled selected>Faculty</option>
                                        @foreach($faculties as $faculty)
                                        <option value="{{ $faculty->slug }}" {{ request('faculty') == $faculty->slug ? 'selected' : '' }}>{{ $faculty->name }}</option>
                                        @endforeach
                                    </select>
                                    <select name="semester" id="semester_select" required>
                                        <option value="" disabled selected>Semester</option>
                                        @for($i = 1; $i <= 8; $i++)
                                            <option value="{{ $i }}" {{ request('semester') == $i ? 'selected' : '' }}>
                                            @if($i == 1)
                                            {{ $i }}st Semester
                                            @elseif($i == 2)
                                            {{ $i }}nd Semester
                                            @elseif($i == 3)
                                            {{ $i }}rd Semester
                                            @else
                                            {{ $i }}th Semester
                                            @endif
                                            </option>
                                        @endfor
                                    </select>
                                    <select name="subject" id="notesSubjectSelect" required>
                                        <option disabled selected>Subject</option>
                                    </select>
                                    <button type="submit"><i class="fa-solid fa-magnifying-glass"></i></button>
                                </form>

                                <script>
                                    document.getElementById('notesFacultySelect').addEventListener('change', function() {
                                        let facultySlug = this.value;
                                        fetch(`/api/subjects/${facultySlug}`)
                                            .then(response => response.json())
                                            .then(data => {
                                                let subjectSelect = document.getElementById('notesSubjectSelect');
                                                subjectSelect.innerHTML = '<option disabled selected>Subject</option>';
                                                data.forEach(subject => {
                                                    let selected = "{{ request('subject') }}" == subject.slug ? 'selected' : '';
                                                    subjectSelect.innerHTML += `<option value="${subject.slug}" ${selected}>${subject.subject_name}</option>`;
                                                });
                                            });
                                    });
                                    
                                    document.getElementById('noteSearchForm').addEventListener('submit', function(e) {
                                        e.preventDefault();
                                        window.location.href = this.action + '?' + new URLSearchParams(new FormData(this)).toString();
                                    });
                                    
                                    // Trigger faculty change if it's preselected
                                    if (document.getElementById('notesFacultySelect').value) {
                                        document.getElementById('notesFacultySelect').dispatchEvent(new Event('change'));
                                    }
                                </script>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="popup-right">
                            <figure>
                            @php
                            $notesAd = $ads->where('position', 'notes')->first();
                            @endphp
                                @if($notesAd)
                                <figure>
                                    <a href="{{ $notesAd->url }}" target="_blank">
                                        <img src="{{ $notesAd->image_url }}" alt="{{ $notesAd->title }}">
                                    </a>
                                </figure>
                                @endif
                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Results Modal -->
<div class="modal modal-lg popupmodal fade" id="resultmodal" tabindex="-1" aria-labelledby="resultmodalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="close-btn">
                <button type="button" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button>
            </div>
            <div class="modal-body">
                <div class="row gy-4">
                    <div class="col-lg-8">
                        <div class="popup-left">
                            <div class="area">
                                <div class="area-topic">
                                    <h2>Tribhuvan University : Check Result</h2>
                                </div>
                                <div class="area-content GreyArea">
                                    <p>View and download your examination results.</p>
                                </div>
                            </div>
                            <div class="popup-content">
                                @foreach($results as $result)
                                <a href="{{ route('results.details', $result) }}">
                                    <li>{{ $result->title }}</li> <i class="fa-solid fa-paperclip"></i>
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="popup-right">
                            <figure>
                            @php
                            $resultAd = $ads->where('position', 'results')->first();
                            @endphp
                                
                                @if($resultAd)
                                <figure>
                                    <a href="{{ $resultAd->url }}" target="_blank">
                                        <img src="{{ $resultAd->image_url }}" alt="{{ $resultAd->title }}">
                                    </a>
                                </figure>
                                @endif
                                

                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Admission Modal -->
<div class="modal modal-lg popupmodal fade" id="admissionmodal" tabindex="-1" aria-labelledby="admissionmodalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="close-btn">
                <button type="button" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button>
            </div>
            <div class="modal-body">
                <div class="row gy-4">
                    <div class="col-lg-8">
                        <div class="popup-left">
                            <div class="area">
                                <div class="area-topic">
                                    <h2>Tribhuvan University : Get Admission</h2>
                                </div>
                                <div class="area-content GreyArea">
                                    <p>Find direct links to admission portals and forms.</p>
                                </div>
                            </div>
                            <div class="popup-content">
                                @foreach($admissions as $admission)
                                <a href="{{ route('admission.details', $admission) }}">
                                    <li>{{ $admission->title }}</li> <i class="fa-solid fa-paperclip"></i>
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="popup-right">
                            <figure>
                            @php
                            $admAd = $ads->where('position', 'admission')->first();
                            @endphp
                                
                                @if($admAd )
                                <figure>
                                    <a href="{{ $admAd->url }}" target="_blank">
                                        <img src="{{ $admAd->image_url }}" alt="{{ $admAd->title }}">
                                    </a>
                                </figure>
                                @endif
                                

                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Entrance Modal -->
<div class="modal modal-lg popupmodal fade" id="entrancemodal" tabindex="-1" aria-labelledby="entrancemodalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="close-btn">
                <button type="button" data-bs-dismiss="modal" aria-label="Close"><i class="fa-regular fa-circle-xmark"></i></button>
            </div>
            <div class="modal-body">
                <div class="row gy-4">
                    <div class="col-lg-8">
                        <div class="popup-left">
                            <div class="area">
                                <div class="area-topic">
                                    <h2>Tribhuvan University : Entrance Form</h2>
                                </div>
                                <div class="area-content GreyArea">
                                    <p>Apply for university entrance examinations online.</p>
                                </div>
                            </div>
                            <div class="popup-content">
                                @foreach($entrances as $entrance)
                                <a href="{{ route('entrance.details', $entrance) }}">
                                    <li>{{ $entrance->title }}</li> <i class="fa-solid fa-paperclip"></i>
                                </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="popup-right">
                            <figure>
                            @php
                            $entAd = $ads->where('position', 'entrances')->first();
                            @endphp
                                @if($entAd)
                                <figure>
                                    <a href="{{ $entAd->url }}" target="_blank">
                                        <img src="{{ $entAd->image_url }}" alt="{{ $entAd->title }}">
                                    </a>
                                </figure>
                                @endif

                            </figure>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection