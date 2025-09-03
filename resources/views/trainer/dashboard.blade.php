@extends('trainer.layouts.master')
@section('body')
  <style>
    /*.card {*/
    /*  border: 1px solid #e0e0e0;*/
    /*  border-radius: 8px;*/
    /*  box-shadow: 0 2px 8px rgba(0,0,0,0.05);*/
    /*  padding: 20px;*/
    /*  max-width: 500px;*/
    /*  margin: auto;*/
    /*}*/
    /*.card-header {*/
    /*  border-bottom: 1px solid #eee;*/
    /*  margin-bottom: 20px;*/
    /*}*/
    /*.card-title {*/
    /*  font-size: 20px;*/
    /*  font-weight: bold;*/
    /*  color: #2c59d7;*/
    /*}*/

    .chart-container {
    position: relative;
    margin: auto;
    height: 300px;
    width: 300px;
    }

    .legend {
    display: flex;
    justify-content: center;
    margin-top: 20px;
    }

    .legend span {
    margin: 0 15px;
    display: flex;
    align-items: center;
    font-size: 14px;
    color: #555;
    }

    .legend i {
    width: 12px;
    height: 12px;
    display: inline-block;
    margin-right: 6px;
    border-radius: 50%;
    }

    a {
    color: black !important;
    text-decoration: none !important;
    }

    a:hover {
    color: black !important;
    }
  </style>
  <div class="container">
    <div class="page-inner">
    <div class="row">
      <div class="col-sm-6 col-md-4">
      <div class="card card-stats card-round">
        <div class="card-body">
        <div class="row align-items-center">
          <div class="col-icon">
          <div class="icon-big text-center icon-success bubble-shadow-small">
          <i class="fas fa-users"></i>
          </div>
          </div>
          <div class="col col-stats ms-3 ms-sm-0">
          <div class="numbers">
            <p class="card-category"><a href="{{ url('trainer/memberlist') }}">Total </a></p>
            <h4 class="card-title">Members</h4>
          </div>
          </div>
        </div>
        </div>
      </div>
      </div>
      <div class="col-sm-6 col-md-4">
      <div class="card card-stats card-round">
        <div class="card-body">
        <div class="row align-items-center">
          <div class="col-icon">
          <div class="icon-big text-center icon-info bubble-shadow-small">
            <i class="fas fa-user-tie"></i>
          </div>
          </div>
          <div class="col col-stats ms-3 ms-sm-0">
          <div class="numbers">
            <p class="card-category"><a href="{{ url('trainer/attendence') }}">Total </a></p>
            <h4 class="card-title">Trainers</h4>
          </div>
          </div>
        </div>
        </div>
      </div>
      </div>
      <div class="col-sm-6 col-md-4">
      <div class="card card-stats card-round">
        <div class="card-body">
        <div class="row align-items-center">
          <div class="col-icon">
          <div class="icon-big text-center icon-warning bubble-shadow-small">
            <i class="fas fa-bullhorn"></i>
          </div>
          </div>
          <div class="col col-stats ms-3 ms-sm-0">
          <div class="numbers">
            <p class="card-category"><a href="{{ url('trainer/class') }}">Show</a></p>
            <h4 class="card-title">Class & Schedule</h4>
          </div>
          </div>
        </div>
        </div>
      </div>
      </div>
      <div class="col-sm-6 col-md-4">
      <div class="card card-stats card-round">
        <div class="card-body">
        <div class="row align-items-center">
          <div class="col-icon">
          <div class="icon-big text-center icon-danger bubble-shadow-small">
            <i class="fas fa-utensils"></i>
          </div>
          </div>
          <div class="col col-stats ms-3 ms-sm-0">
          <div class="numbers">
            <p class="card-category"><a href="{{ url('trainer/diet') }}">Plans</a></p>
            <h4 class="card-title">Diet</h4>
          </div>
          </div>
        </div>
        </div>
      </div>
      </div>
      <div class="col-sm-6 col-md-4">
      <div class="card card-stats card-round">
        <div class="card-body">
        <div class="row align-items-center">
          <div class="col-icon">
          <div class="icon-big text-center icon-success bubble-shadow-small">
            <i class="fas fa-calendar-alt"></i>
          </div>
          </div>
          <div class="col col-stats ms-3 ms-sm-0">
          <div class="numbers">
            <p class="card-category"><a href="{{ url('trainer/workout') }}">Plans</a></p>
            <h4 class="card-title">Workout</h4>
          </div>
          </div>
        </div>
        </div>
      </div>
      </div>
      <div class="col-sm-6 col-md-4">
      <div class="card card-stats card-round">
        <div class="card-body">
        <div class="row align-items-center">
          <div class="col-icon">
          <div class="icon-big text-center icon-primary bubble-shadow-small">
            <i class="fas fa-comment-dots"></i>
          </div>
          </div>
          <div class="col col-stats ms-3 ms-sm-0">
          <div class="numbers">
            <p class="card-category"><a href="{{ url('trainer/attendence/member') }}">All</a></p>
            <h4 class="card-title">Attendence</h4>
          </div>
          </div>
        </div>
        </div>
      </div>
      </div>

    </div>
    <!-- <div class="row">
      <div class="col-md-6">
      <div class="card">
        <div class="card-header">
        <div class="card-title">Chart</div>
        </div>
        <div class="card-body">
        <div class="chart-container">
          <canvas id="appointmentChart" width="400" height="400"></canvas>
        </div> -->
        <!-- <div class="legend mt-3">
      <span><i
      style="background-color: #007bff; width: 12px; height: 12px; display: inline-block; margin-right: 5px;"></i>
      Pending </span>
      <span><i
      style="background-color: #ff4c58; width: 12px; height: 12px; display: inline-block; margin-right: 5px;"></i>
      Cancelled</span>
      <span><i
      style="background-color: #ffb74d; width: 12px; height: 12px; display: inline-block; margin-right: 5px;"></i>
      Confirmed</span>
      </div> -->
        <!-- </div>
      </div>
      </div>
    </div> -->

    </div>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2"></script>

  <script>
    const ctx = document.getElementById('appointmentChart').getContext('2d');

    const data = {
    labels: ['Pending', 'Cancelled', 'Confirmed'],
    datasets: [{
      label: 'Appointments',
      data: [10, 10, 10],
      backgroundColor: [
      '#007bff',
      '#ff4c58',
      '#ffb74d'
      ],
      borderWidth: 1
    }]
    };

    const config = {
    type: 'pie',
    data: data,
    options: {
      responsive: true,
      plugins: {
      legend: {
        display: false
      }
      }
    }
    };

    new Chart(ctx, config);
  </script>

  <script>
    window.addEventListener("pageshow", function (event) {
    if (event.persisted || (window.performance && window.performance.getEntriesByType("navigation")[0].type === "back_forward")) {
      window.location.reload();
    }
    });
  </script>

@endsection