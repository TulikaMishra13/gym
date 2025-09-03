@extends('member.layouts.master')
@section('body')

<main class="app-main">
    <!-- 🔹 Page Header -->
    <div class="app-content-header py-3 border-bottom bg-light">
        <div class="container-fluid">
            
            <div class="row align-items-center">
                <div class="col-12 d-flex align-items-center gap-2">
                    <i data-feather="dumbbell" class="text-primary"></i>
                    <div>
                        <h4 class="mb-0">My Weekly Workout Plan</h4>
                        <p class="text-muted mb-0">Customized routine (with or without trainer)</p>
                    </div>
                </div>
            </div>  
        </div>
    </div>

    <!-- 🔹 Workout Listing (All inside one Card) -->
    <div class="app-content-body py-4">
        <div class="container-fluid">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light">
                    <h6 class="mb-0">Weekly Plan</h6>
                </div>
                <div class="card-body">
                    
                    <!-- Tabs for 6 Days (Mon–Sat) -->
                    <ul class="nav nav-pills mb-3 justify-content-center" id="pills-tab" role="tablist">
                        @php 
                            $days = ['Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
                        @endphp
                        @foreach($days as $key=>$day)
                        <li class="nav-item" role="presentation">
                            <button class="nav-link {{ $key==0 ? 'active' : '' }}" id="pills-{{$day}}-tab" 
                                data-bs-toggle="pill" data-bs-target="#pills-{{$day}}" type="button" role="tab">
                                {{$day}}
                            </button>
                        </li>
                        @endforeach
                    </ul>

                    <!-- Tab Content -->
                    <div class="tab-content" id="pills-tabContent">
                        @foreach($days as $key=>$day)
                        <div class="tab-pane fade {{ $key==0 ? 'show active' : '' }}" id="pills-{{$day}}" role="tabpanel">

                            <!-- Workout Table -->
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Exercise</th>
                                        <th>Sets x Reps</th>
                                        <th>Weight</th>
                                        <th>Rest</th>
                                        <th>Trainer</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        // Default workout plan (if no trainer)
                                        $defaultPlan = [
                                            "Monday" => [
                                                ["Bench Press", "4 x 12", "40 Kg", "90 sec"],
                                                ["Push Ups", "3 x 20", "-", "60 sec"],
                                                ["Plank", "3 x 60 sec", "-", "60 sec"]
                                            ],
                                            "Tuesday" => [
                                                ["Squats", "4 x 15", "50 Kg", "120 sec"],
                                                ["Lunges", "3 x 12 (each leg)", "Bodyweight", "60 sec"],
                                                ["Leg Press", "3 x 15", "80 Kg", "90 sec"]
                                            ],
                                            "Wednesday" => [
                                                ["Deadlift", "4 x 10", "60 Kg", "120 sec"],
                                                ["Pull Ups", "3 x 12", "Bodyweight", "90 sec"],
                                                ["Bicep Curls", "3 x 15", "10 Kg", "60 sec"]
                                            ],
                                            "Thursday" => [
                                                ["Shoulder Press", "4 x 12", "15 Kg", "90 sec"],
                                                ["Lateral Raise", "3 x 15", "5 Kg", "60 sec"],
                                                ["Plank Side Hold", "3 x 45 sec", "-", "45 sec"]
                                            ],
                                            "Friday" => [
                                                ["Incline Bench Press", "4 x 10", "35 Kg", "90 sec"],
                                                ["Dips", "3 x 12", "Bodyweight", "60 sec"],
                                                ["Crunches", "3 x 20", "-", "45 sec"]
                                            ],
                                            "Saturday" => [
                                                ["Burpees", "3 x 15", "-", "60 sec"],
                                                ["Mountain Climbers", "3 x 30 sec", "-", "45 sec"],
                                                ["Jump Rope", "5 x 1 min", "-", "30 sec"]
                                            ]
                                        ];
                                    @endphp

                                    @foreach($defaultPlan[$day] as $index => $exercise)
                                    <tr>
                                        <td>{{ $index+1 }}</td>
                                        <td>{{ $exercise[0] }}</td>
                                        <td>{{ $exercise[1] }}</td>
                                        <td>{{ $exercise[2] }}</td>
                                        <td>{{ $exercise[3] }}</td>
                                        <td>
                                            @if(isset($user->trainer))
                                                <i data-feather="user"></i> {{ $user->trainer->name }}
                                            @else
                                                <span class="badge bg-secondary">Self</span>
                                            @endif
                                        </td>
                                        <td><span class="badge bg-warning">Pending</span></td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<!-- ✅ Feather Init -->
<script src="https://unpkg.com/feather-icons"></script>
<script>
    feather.replace();
</script>
@endsection
