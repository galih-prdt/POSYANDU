@extends('v_layouts.app')

@section('content')
    <section class="section dashboard">
        <div class="row">
            <!-- Card: Total Balita -->
            <div class="col-md-4">
                <div class="card bg-info text-white">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5>Jumlah Balita</h5>
                            <h3>{{ $jumlahBalita }}</h3>
                        </div>
                        <i class="bi bi-people-fill fs-1"></i>
                    </div>
                </div>
            </div>

            <!-- Card: jumlah Ibu Hamil -->
            <div class="col-md-4">
                <div class="card bg-warning text-white">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5>jumlah Ibu Hamil</h5>
                            <h3>{{ $jumlahIbuHamil }}</h3>
                        </div>
                        <i class="bi bi-person-standing-dress fs-1"></i>
                    </div>
                </div>
            </div>

            <!-- Card: jumlah Pemeriksaan -->
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5>Pemeriksaan Balita</h5>
                            <h3>{{ $jumlahPemeriksaanBalita }}</h3>
                        </div>
                        <i class="bi bi-clipboard-pulse fs-1"></i>
                    </div>
                </div>
            </div>

            <!-- Card: jumlah Pemeriksaan Lansia -->
            <div class="col-md-4">
                <div class="card bg-danger text-white">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5>Pemeriksaan Lansia</h5>
                            <h3>{{ $jumlahPemeriksaanLansia }}</h3>
                        </div>
                        <i class="bi bi-heart-pulse fs-1"></i>
                    </div>
                </div>
            </div>

            <!-- Card: jumlah Kegiatan Posyandu -->
            <div class="col-md-4">
                <div class="card bg-primary text-white">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5>Kegiatan Posyandu</h5>
                            <h3>{{ $jumlahKegiatan }}</h3>
                        </div>
                        <i class="bi bi-calendar-event fs-1"></i>
                    </div>
                </div>
            </div>

        </div>

        <!-- Grafik -->
        <!-- Grafik Pemeriksaan Balita Bulanan -->
        <div class="card mb-4">
            <div class="card-header">
                Grafik Pemeriksaan Balita Bulanan
            </div>
            <div class="card-body">
                <canvas id="chartPemeriksaan"></canvas>
            </div>
        </div>

        <!-- Baris Kanan Kiri -->
        <div class="row">
            <!-- Kiri: Distribusi Usia Balita -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        Distribusi Usia Balita
                    </div>
                    <div class="card-body">
                        <canvas id="chartUsiaBalita"></canvas>
                    </div>
                </div>
            </div>

            <!-- Kanan: Pemeriksaan Ibu Hamil -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        Grafik Pemeriksaan Ibu Hamil Bulanan
                    </div>
                    <div class="card-body">
                        <canvas id="chartPemeriksaanIbu"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script>
        // Chart Pemeriksaan Ibu Hamil
        const ctxIbu = document.getElementById('chartPemeriksaanIbu').getContext('2d');
        const chartPemeriksaanIbu = new Chart(ctxIbu, {
            type: 'line',
            data: {
                labels: {!! json_encode($bulan) !!},
                datasets: [{
                    label: 'Pemeriksaan Ibu Hamil',
                    data: {!! json_encode($jumlahPemeriksaanIbuHamilBulanan) !!},
                    fill: false,
                    borderColor: 'rgba(255, 99, 132, 0.8)',
                    backgroundColor: 'rgba(255, 99, 132, 0.5)',
                    tension: 0.3,
                    pointRadius: 5,
                    pointHoverRadius: 7,
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>

    <script>
        const ctx = document.getElementById('chartPemeriksaan').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($bulan) !!},
                datasets: [{
                    label: 'Pemeriksaan Balita',
                    data: {!! json_encode($jumlahPemeriksaan) !!},
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
    <script>
        // Chart Distribusi Usia Balita
        const ctxUsia = document.getElementById('chartUsiaBalita').getContext('2d');
        const chartUsiaBalita = new Chart(ctxUsia, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($usiaLabels) !!},
                datasets: [{
                    label: 'Jumlah Balita',
                    data: {!! json_encode($usiaData) !!},
                    backgroundColor: [
                        '#4e73df', // biru
                        '#1cc88a', // hijau
                        '#36b9cc', // cyan
                        '#f6c23e' // kuning
                    ],
                    hoverOffset: 30
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                    }
                }
            }
        });
    </script>
@endsection
