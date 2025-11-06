@extends('frontend.layouts.app')

@section('content')
    <section class="section bg-light py-5">
        <div class="container">
            <div class="section-title text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold text-primary">Riwayat Pemeriksaan Balita</h2>
                <p class="text-muted">Pantau pertumbuhan dan kesehatan buah hati Anda secara berkala.</p>
            </div>

            @if ($pemeriksaanBalita->count())
                {{-- TABEL RIWAYAT --}}
                <div class="table-responsive mb-5" data-aos="fade-up">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-primary text-center">
                            <tr>
                                <th>No</th>
                                <th>Nama Balita</th>
                                <th>Tanggal Periksa</th>
                                <th>Berat Badan (kg)</th>
                                <th>Tinggi Badan (cm)</th>
                                <th>Imunisasi</th>
                                <th>Vitamin</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pemeriksaanBalita as $index => $periksa)
                                <tr>
                                    <td class="text-center">{{ $index + 1 }}</td>
                                    <td>{{ $periksa->balita->nama }}</td>
                                    <td>{{ \Carbon\Carbon::parse($periksa->tanggal_periksa)->translatedFormat('d F Y') }}
                                    </td>
                                    <td class="text-center">{{ $periksa->berat_badan }}</td>
                                    <td class="text-center">{{ $periksa->tinggi_badan }}</td>
                                    <td>{{ $periksa->imunisasi ?? '-' }}</td>
                                    <td>{{ $periksa->vitamin ?? '-' }}</td>
                                    <td>{{ $periksa->keterangan ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- GRAFIK PERTUMBUHAN --}}
                <div class="card shadow rounded-4" data-aos="fade-up" data-aos-delay="150">
                    <div class="card-body">
                        <h5 class="card-title text-center text-dark mb-4">Grafik Pertumbuhan Balita</h5>
                        <canvas id="growthChart" height="120"></canvas>
                    </div>
                </div>
            @else
                <div class="alert alert-info text-center" data-aos="fade-up">
                    Belum ada data pemeriksaan balita yang tersedia.
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('growthChart').getContext('2d');
        const growthChart = new Chart(ctx, {
            type: 'bar', // <-- ubah jadi bar
            data: {
                labels: @json($pemeriksaanBalita->pluck('tanggal_periksa')->map(fn($d) => \Carbon\Carbon::parse($d)->translatedFormat('d M Y'))),
                datasets: [{
                        label: 'Berat Badan (kg)',
                        data: @json($pemeriksaanBalita->pluck('berat_badan')),
                        backgroundColor: 'rgba(75, 192, 192, 0.6)',
                        borderColor: 'rgba(75, 192, 192, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Tinggi Badan (cm)',
                        data: @json($pemeriksaanBalita->pluck('tinggi_badan')),
                        backgroundColor: 'rgba(153, 102, 255, 0.6)',
                        borderColor: 'rgba(153, 102, 255, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
    </script>
@endpush
