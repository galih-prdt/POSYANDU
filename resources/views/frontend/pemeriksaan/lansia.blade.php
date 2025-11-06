@extends('frontend.layouts.app')

@section('content')
    <section class="section bg-light py-5">
        <div class="container">
            <div class="section-title text-center mb-5" data-aos="fade-up">
                <h2 class="fw-bold text-success">Riwayat Pemeriksaan Lansia</h2>
                <p class="text-muted">Catatan pemeriksaan kesehatan lansia.</p>
            </div>

            @if ($dataLansia->count())
                @foreach ($dataLansia as $lansia)
                    <div class="mb-5">
                        <h4 class="text-dark mb-3">
                            {{ $lansia->nama_lengkap }}
                            (Usia: {{ \Carbon\Carbon::parse($lansia->tanggal_lahir)->age }} tahun)
                        </h4>

                        {{-- TABEL RIWAYAT --}}
                        @if ($lansia->pemeriksaan->count())
                            <div class="table-responsive mb-4" data-aos="fade-up">
                                <table class="table table-bordered table-striped align-middle">
                                    <thead class="table-success text-center">
                                        <tr>
                                            <th>No</th>
                                            <th>Tanggal Periksa</th>
                                            <th>Tekanan Darah</th>
                                            <th>Gula Darah</th>
                                            <th>Keluhan</th>
                                            <th>Catatan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($lansia->pemeriksaan as $index => $periksa)
                                            <tr>
                                                <td class="text-center">{{ $index + 1 }}</td>
                                                <td>{{ \Carbon\Carbon::parse($periksa->tanggal_periksa)->translatedFormat('d F Y') }}
                                                </td>
                                                <td class="text-center">{{ $periksa->tekanan_darah ?? '-' }}</td>
                                                <td class="text-center">{{ $periksa->gula_darah ?? '-' }}</td>
                                                <td>{{ $periksa->keluhan ?? '-' }}</td>
                                                <td>{{ $periksa->catatan ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            {{-- GRAFIK PEMERIKSAAN --}}
                            <div class="card shadow rounded-4 mb-5" data-aos="fade-up" data-aos-delay="150">
                                <div class="card-body">
                                    <h5 class="card-title text-center text-dark mb-4">
                                        Grafik Pemeriksaan {{ $lansia->nama_lengkap }}
                                    </h5>
                                    <canvas id="chartLansia{{ $lansia->id }}" height="120"></canvas>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-warning">
                                Belum ada data pemeriksaan untuk lansia ini.
                            </div>
                        @endif
                    </div>
                @endforeach
            @else
                <div class="alert alert-info text-center" data-aos="fade-up">
                    Belum ada data lansia yang terdaftar.
                </div>
            @endif
        </div>
    </section>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @foreach ($dataLansia as $lansia)
                @if ($lansia->pemeriksaan->count())
                    new Chart(document.getElementById('chartLansia{{ $lansia->id }}').getContext('2d'), {
                        type: 'bar',
                        data: {
                            labels: @json($lansia->pemeriksaan->pluck('tanggal_periksa')->map(fn($d) => \Carbon\Carbon::parse($d)->translatedFormat('d M Y'))),
                            datasets: [{
                                    label: 'Tekanan Darah',
                                    data: @json($lansia->pemeriksaan->pluck('tekanan_darah')),
                                    backgroundColor: 'rgba(75, 192, 192, 0.6)',
                                    borderColor: 'rgba(75, 192, 192, 1)',
                                    borderWidth: 1
                                },
                                {
                                    label: 'Gula Darah',
                                    data: @json($lansia->pemeriksaan->pluck('gula_darah')),
                                    backgroundColor: 'rgba(255, 206, 86, 0.6)',
                                    borderColor: 'rgba(255, 206, 86, 1)',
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
