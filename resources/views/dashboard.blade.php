@extends('layouts.app')

@section('title', 'Dashboard')

@section('breadcrumb')
  <div class="breadcrumb-item active"><a href="#">Dashboard</a></div>
@endsection

@section('content')
  <div class="row">
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12">
      <div class="card card-statistic-1">
        <div class="card-icon bg-primary">
          <i class="far fa-user"></i>
        </div>
        <div class="card-wrap">
          <div class="card-header">
            <h4>Total Users</h4>
          </div>
          <div class="card-body">
            {{ $totalUsers ?? 0 }}
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12">
      <div class="card card-statistic-1">
        <div class="card-icon bg-danger">
          <i class="fas fa-box"></i>
        </div>
        <div class="card-wrap">
          <div class="card-header">
            <h4>Topup Packages</h4>
          </div>
          <div class="card-body">
            {{ $totalPackages ?? 0 }}
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12">
      <div class="card card-statistic-1">
        <div class="card-icon bg-warning">
          <i class="fas fa-history"></i>
        </div>
        <div class="card-wrap">
          <div class="card-header">
            <h4>Pending Topups</h4>
          </div>
          <div class="card-body">
            {{ $pendingTopups ?? 0 }}
          </div>
        </div>
      </div>
    </div>
    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-12">
      <div class="card card-statistic-1">
        <div class="card-icon bg-success">
          <i class="fas fa-check-circle"></i>
        </div>
        <div class="card-wrap">
          <div class="card-header">
            <h4>Success Topups</h4>
          </div>
          <div class="card-body">
            {{ $successTopups ?? 0 }}
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-lg-8 col-md-12 col-12 col-sm-12">
      <div class="card">
        <div class="card-header">
          <h4>Statistics</h4>
          <div class="card-header-action">
            <div class="btn-group">
              <a href="#" class="btn btn-primary">Week</a>
              <a href="#" class="btn">Month</a>
            </div>
          </div>
        </div>
        <div class="card-body">
          <canvas id="myChart" height="182"></canvas>
        </div>
      </div>
    </div>
    <div class="col-lg-4 col-md-12 col-12 col-sm-12">
      <div class="card">
        <div class="card-header">
          <h4>Recent Activities</h4>
        </div>
        <div class="card-body">
          <ul class="list-unstyled list-unstyled-border">
            <li class="media">
              <img class="mr-3 rounded-circle" width="50" src="https://ui-avatars.com/api/?name=User+1&background=6777ef&color=fff" alt="avatar">
              <div class="media-body">
                <div class="float-right text-primary">Now</div>
                <div class="media-title">User 1</div>
                <span class="text-small text-muted">Logged in to the system</span>
              </div>
            </li>
            <li class="media">
              <img class="mr-3 rounded-circle" width="50" src="https://ui-avatars.com/api/?name=User+2&background=fc544b&color=fff" alt="avatar">
              <div class="media-body">
                <div class="float-right text-primary">12 min</div>
                <div class="media-title">User 2</div>
                <span class="text-small text-muted">Updated profile settings</span>
              </div>
            </li>
            <li class="media">
              <img class="mr-3 rounded-circle" width="50" src="https://ui-avatars.com/api/?name=User+3&background=ffa426&color=fff" alt="avatar">
              <div class="media-body">
                <div class="float-right text-primary">1 hr</div>
                <div class="media-title">User 3</div>
                <span class="text-small text-muted">Created a new report</span>
              </div>
            </li>
            <li class="media">
              <img class="mr-3 rounded-circle" width="50" src="https://ui-avatars.com/api/?name=User+4&background=47c363&color=fff" alt="avatar">
              <div class="media-body">
                <div class="float-right text-primary">2 hrs</div>
                <div class="media-title">User 4</div>
                <span class="text-small text-muted">Exported data to CSV</span>
              </div>
            </li>
          </ul>
          <div class="text-center pt-1 pb-1">
            <a href="#" class="btn btn-primary btn-lg btn-round">View All</a>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script>
  var ctx = document.getElementById("myChart").getContext('2d');
  var myChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ["Sunday", "Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday"],
      datasets: [{
        label: 'Sales',
        data: [460, 458, 330, 502, 430, 610, 488],
        borderWidth: 2,
        backgroundColor: 'rgba(103,119,239,.2)',
        borderColor: 'rgba(103,119,239,.7)',
        pointBackgroundColor: '#ffffff',
        pointRadius: 4,
        fill: true,
        tension: 0.4
      },
      {
        label: 'Revenue',
        data: [390, 600, 410, 380, 520, 410, 550],
        borderWidth: 2,
        backgroundColor: 'rgba(252,84,75,.2)',
        borderColor: 'rgba(252,84,75,.7)',
        pointBackgroundColor: '#ffffff',
        pointRadius: 4,
        fill: true,
        tension: 0.4
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { display: true, position: 'bottom' }
      },
      scales: {
        y: { beginAtZero: true }
      }
    }
  });
</script>
@endpush
