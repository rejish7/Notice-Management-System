@extends('backends.layouts.app')

@section('content')
<main class="dashboard">
  <div class="pagetitle d-flex justify-content-between align-items-center">
    <div>
      <h1 class="h4">{{ $settings->site_name ?? 'University Nepal' }}</h1>
    </div>
  </div>

  <section class="section dashboard">
    <div class="row">
      <!-- Recent Notices Column -->
      <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="card-title mb-0 h6">Recent Notices</h5>
              <div class="dropdown">
                <ul class="dropdown-menu">
                  <li><a class="dropdown-item small" href="#" data-filter="all">All Notices</a></li>
                  @foreach($noticeCategories as $category)
                  <li><a class="dropdown-item small" href="#" data-filter="{{ $category }}">{{ $category }}</a></li>
                  @endforeach
                </ul>
              </div>
            </div>

            <div class="notice-list">
              @forelse($recentNotices as $notice)
              <div class="notice-item p-2 mb-2 border-bottom">
                <div class="d-flex justify-content-between">
                  <div>
                    <h6 class="mb-1 small">{{ $notice->title }}</h6>
                    <div class="text-muted x-small">
                      <span class="ms-2"><i class="bi bi-calendar3"></i> {{ $notice->created_at->format('M d, Y') }}</span>
                    </div>
                  </div>
                </div>
              </div>
              @empty
              <div class="text-center py-3">
                <p class="text-muted small">No notices found</p>
              </div>
              @endforelse

              <div class="text-center mt-3">
                <a href="{{ route('admin.notices.index') }}" class="btn btn-outline-primary btn-sm">View All Notices</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Recent Ads Column -->
      <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="card-title mb-0 h6">Recent Advertisement</h5>
            </div>

            <div class="notice-list">
              @forelse($recentAds as $ad)
              <div class="notice-item p-2 mb-2 border-bottom">
                <div class="d-flex justify-content-between">
                  <div>
                    <h6 class="mb-1 small">{{ $ad->title }}</h6>
                    <div class="text-muted x-small">
                      <span class="ms-2"><i class="bi bi-calendar3"></i> {{ $ad->created_at->format('M d, Y') }}</span>
                    </div>
                  </div>
                </div>
              </div>
              @empty
              <div class="text-center py-3">
                <p class="text-muted small">No notices found</p>
              </div>
              @endforelse

              <div class="text-center mt-3">
                <a href="{{ route('admin.ads.index') }}" class="btn btn-outline-primary btn-sm">View All Ads</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Recent Entrance Column -->
      <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="card-title mb-0 h6">Recent Entrance</h5>
            </div>

            <div class="notice-list">
              @forelse($recentEntrances as $entrance)
              <div class="notice-item p-2 mb-2 border-bottom">
                <div class="d-flex justify-content-between">
                  <div>
                    <h6 class="mb-1 small">{{ $entrance->title }}</h6>
                    <div class="text-muted x-small">
                      <span class="ms-2"><i class="bi bi-calendar3"></i> {{ $entrance->created_at->format('M d, Y') }}</span>
                    </div>
                  </div>
                </div>
              </div>
              @empty
              <div class="text-center py-3">
                <p class="text-muted small">No entrances found</p>
              </div>
              @endforelse

              <div class="text-center mt-3">
                <a href="{{ route('admin.entrances.index') }}" class="btn btn-outline-primary btn-sm">View All Entrances</a>
              </div>
            </div>
          </div>
        </div>
      </div>    </div>
  </section>
</main>
@endsection

@section('scripts')
<script>
document.addEventListener("DOMContentLoaded", () => {
  // Notice Analytics Chart
  if (document.getElementById('noticeAnalytics')) {
    const chart = new ApexCharts(document.getElementById('noticeAnalytics'), {
      chart: {
        type: 'area',
        height: 300,
        toolbar: {
          show: false
        }
      },
      series: [{
        name: 'Views',
        data: []
      }, {
        name: 'Engagement',
        data: []
      }],
      xaxis: {
        categories: [],
      },
      colors: ['#4154f1', '#2eca6a'],
      fill: {
        type: 'gradient',
        gradient: {
          shadeIntensity: 1,
          opacityFrom: 0.4,
          opacityTo: 0.1,
          stops: [0, 90, 100]
        }
      }
    });
    chart.render();
  }
});
</script>
@endsection