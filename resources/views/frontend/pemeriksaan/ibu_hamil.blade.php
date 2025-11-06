@extends('frontend.layouts.app')

@section('content')
    <section class="section bg-light py-5">
        <div class="container">
            <div class="section-title text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold text-primary">Riwayat Pemeriksaan Ibu Hamil</h2>
                <p class="text-muted">Catatan pemeriksaan kehamilan Anda.</p>
            </div>

            @if ($dataIbuHamil->count())
                @foreach ($dataIbuHamil as $ibu)
                    <div class="mb-5">
                        <h4 class="text-dark mb-3">
                            {{ $ibu->nama_lengkap }}
                            (Usia: {{ \Carbon\Carbon::parse($ibu->tanggal_lahir)->age }} tahun)
                        </h4>

                        {{-- TABEL RIWAYAT --}}
                        @if ($ibu->pemeriksaan->count())
                            <div class="table-responsive mb-4" data-aos="fade-up">
                                <table class="table table-bordered table-striped align-middle">
                                    <thead class="table-primary text-center">
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal Periksa</th>
                                            <th>Usia Kehamilan (minggu)</th>
                                            <th>Tekanan Darah</th>
                                            <th>Detak Jantung</th>
                                            <th>Berat Badan (kg)</th>
                                            <th>Keluhan</th>
                                            <th>Catatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($ibu->pemeriksaan as $index => $periksa)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td>{{ \Carbon\Carbon::parse($periksa->tanggal_periksa)->translatedFormat('d F Y') }}
                                                </td>
                                                <td class="text-center">{{ $periksa->usia_kehamilan }}</td>
                                                <td>{{ $periksa->tekanan_darah }}</td>
                                                <td>{{ $periksa->detak_jantung }}</td>
                                                <td class="text-center">{{ $periksa->berat_badan }}</td>
                                                <td>{{ $periksa->keluhan ?? '-' }}</td>
                                                <td>{{ $periksa->catatan ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- GRAFIK BERAT BADAN & USIA KEHAMILAN --}}
                            <div class="card shadow rounded-4 mb-5" data-aos="fade-up" data-aos-delay="150">
                                <div class="card-body">
                                    <h5 class="card-title text-center text-dark mb-4">Grafik Pemeriksaan
                                        {{ $ibu->nama_lengkap }}</h5>
                                    <canvas id="chartIbu{{ $ibu->id }}" height="120"></canvas>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                Belum ada data pemeriksaan untuk ibu hamil ini.
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                <div class="alert alert-info text-center" data-aos="fade-up">
                    Belum ada data ibu hamil yang terdaftar.
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @foreach ($dataIbuHamil as $ibu)
                @if ($ibu->pemeriksaan->count())
                    new Chart(document.getElementById('chartIbu{{ $ibu->id }}').getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: @json($ibu->pemeriksaan->pluck('tanggal_periksa')->map(fn($d) => \Carbon\Carbon::parse($d)->translatedFormat('d M Y'))),
                            datasets: [{
                                    label: 'Berat Badan (kg)',
                                    data: @json($ibu->pemeriksaan->pluck('berat_badan')),
                                    backgroundColor: 'rgba(255, 99, 132, 0.6)',
                                    borderColor: 'rgba(255, 99, 132, 1)',
                                    borderWidth: 1
                                },
                                {
                                    label: 'Usia Kehamilan (minggu)',
                                    data: @json($ibu->pemeriksaan->pluck('usia_kehamilan')),
                                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                                    borderColor: 'rgba(54, 162, 235, 1)',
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
                @endif
            @endforeach
        });
    </script>
@endpush
