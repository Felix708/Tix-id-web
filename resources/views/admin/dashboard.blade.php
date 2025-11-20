@extends('templates.app')

@section('content')
    <div class="container my-5">
        <h5>Grafik Pembelian Tiket</h5>
        <div class="row">
            <div class="col-6">
                <h5>Pembelian tiket bulan ini</h5>
                <canvas id="chartBar"></canvas>
            </div>
            <div class="col-3">
                <h5>Perbandingan film aktif dan non aktif</h5>
                <canvas id="chartPie"></canvas>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        let labelChartBar = null;
        let dataChartBar = null;
        let dataChartPie = null;
        // dijalankan ketika browser sudah generate kode HTML nuya (pas di refresh)
        $(function() {
            $.ajax({
                url: "{{ route('admin.tickets.chart') }}",
                method: 'get',
                success: function(response) {
                    labelChartBar = response.labels;
                    dataChartBar = response.data;
                    // panggil func untuk munculi chart
                    showChart();
                },
                error: function(err) {
                    alert('gagal mengambil data untuk chart ticket');
                }
            })
        });

        $.ajax({
            url: '{{ route('admin.movies.chart') }}',
            method: 'get',
            success: function(response) {
                dataChartPie = response.data;
                showChartPie();
            },
            error: function(err) {
                alert('gagal mengambil data untuk chart film! lmao XD')
            }
        })

        function showChart() {
            const ctx = document.getElementById('chartBar');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labelChartBar,
                    datasets: [{
                        label: 'Pembelian tiket bulan ini',
                        data: dataChartBar,
                        borderWidth: 1
                    }]
                },
                options: {
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });
        }

        function showChartPie() {
            const ctx2 = document.getElementById('chartPie');

            new Chart(ctx2, {
                type: 'pie',
                data: {
                    labels: [
                        'Film Aktif',
                        'Film Non-Aktif'
                    ],
                    datasets: [{
                        label: 'Film yang aktif dan non-aktif',
                        data: dataChartPie,
                        backgroundColor: [
                            'rgb(255, 99, 132)',
                            'rgb(54, 162, 235)',
                        ],
                        hoverOffset: 4
                    }]
                }
            });
        }
    </script>
@endpush
