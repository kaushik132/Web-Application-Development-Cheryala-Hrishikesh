@extends('dashboard.layout.main')
@section('content')



<div class="container my-4">
    <!-- Top Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card p-3">
                <h5>Total Applicants</h5>
                <p>{{$applications}}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <h5>Active Internships</h5>
                <p>{{$internship}}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <h5>Registered Students</h5>
                <p>{{ $students }}</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3">
                <h5>Popular Category</h5>
                <p>Software Development</p>
            </div>
        </div>
    </div>

    <!-- Charts Section -->
    <div class="row g-3">
        <div class="col-md-6">
            <div class="chart-container">
                <h5 class="mb-3 text-center">Applicants by Category</h5>
                <canvas id="categoryChart"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="chart-container">
                <h5 class="mb-3 text-center">Monthly Applications</h5>
                <canvas id="monthlyChart"></canvas>
            </div>
        </div>
    </div>
</div>
<script>
    let categoryLabels = @json($categoryData->pluck('category'));
    let categoryValues = @json($categoryData->pluck('total'));

    let monthlyLabels = @json($monthlyData->pluck('month'));
    let monthlyValues = @json($monthlyData->pluck('total'));
</script>
<script>
const ctxCategory = document.getElementById('categoryChart').getContext('2d');

new Chart(ctxCategory, {
    type: 'bar',
    data: {
        labels: categoryLabels,
        datasets: [{
            label: 'Applicants',
            data: categoryValues,
            backgroundColor: ['#007bff', '#ffc107', '#28a745', '#fd5730', '#6f42c1']
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});

const ctxMonthly = document.getElementById('monthlyChart').getContext('2d');

new Chart(ctxMonthly, {
    type: 'line',
    data: {
        labels: monthlyLabels,
        datasets: [{
            label: 'Applications',
            data: monthlyValues,
            backgroundColor: 'rgba(0,123,255,0.2)',
            borderColor: '#007bff',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>

@endsection
