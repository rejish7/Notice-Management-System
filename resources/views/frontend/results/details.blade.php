  @extends('frontend.layouts.app')

  @section('content')
  <div class="results-section py-5">
      <div class="container">
          <div class="row">
              <div class="col-lg-9">
                  <div class="card border-0 shadow-sm mb-4">
                      <div class="card-body">
                          <!-- Breadcrumb -->
                          

                          <!-- Result Header -->
                          <div class="result-header mb-4">
                              <h1 class="h3 mb-3">{{ $result->title }}</h1>
                              <div class="d-flex flex-wrap gap-4 text-muted mb-3">
                                  @if($result->faculty)
                                      <div><i class="fas fa-university me-2"></i> {{ $result->faculty->name }}</div>
                                  @endif
                                  <div><i class="fas fa-calendar me-2"></i> Published: {{ date('M d, Y', strtotime($result->published_date)) }}</div>
                                  @if($result->exam_date)
                                      <div><i class="fas fa-clock me-2"></i> Exam Date: {{ date('M d, Y', strtotime($result->exam_date)) }}</div>
                                  @endif
                              </div>
                              @if($result->attachment)
                                  <a href="{{ Storage::url($result->attachment) }}" download class="btn btn-primary">
                                      <i class="fas fa-download me-2"></i> Download Result
                                  </a>
                              @endif
                              @if($result->website)
                                  <a href="{{ $result->website }}" target="_blank" class="btn btn-outline-primary ms-2">
                                      <i class="fas fa-external-link-alt me-2"></i> Visit Website
                                  </a>
                              @endif
                          </div>

                          <!-- Result Description -->
                          @if($result->description)
                          <div class="result-description mb-4">
                              <h4 class="mb-3">Result Details</h4>
                              <div class="p-4 bg-white border rounded">
                                  {!! $result->description !!}
                              </div>
                          </div>
                          @endif
                      </div>
                  </div>
              </div>

              <!-- Sidebar -->
              <div class="col-lg-3">
                  <!-- Related Results -->
                  

                  <!-- Advertisements -->
                  @foreach($ads as $ad)
                      @if($ad->position === 'results')
                          <div class="card border-0 shadow-sm mb-4">
                              <div class="card-body p-2">
                                  <img src="{{ Storage::url($ad->image) }}" alt="Advertisement" class="img-fluid rounded">
                                  @if($ad->url)
                                      <a href="{{ $ad->url }}" target="_blank" class="stretched-link"></a>
                                  @endif
                              </div>
                          </div>
                      @endif
                  @endforeach              </div>
          </div>
      </div>
  </div>
  @endsection