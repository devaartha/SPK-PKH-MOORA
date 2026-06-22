<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        // Mengambil data PHP ke JavaScript
        const topPenerima = <?= json_encode($top_penerima ?? []); ?>;
        
        // Memisahkan nama untuk Label dan skor untuk Data Batang
        const labels = topPenerima.map(item => item.nama);
        const dataSkor = topPenerima.map(item => item.skor);

        const ctx = document.getElementById('mooraChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Skor Optimasi',
                    data: dataSkor,
                    backgroundColor: '#0b2f83', // Warna biru pekat sesuai desain sidebar
                    borderRadius: 6,
                    barThickness: 45,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false // Sembunyikan legenda atas karena sudah diwakili teks manual
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 1.0,
                        ticks: {
                            stepSize: 0.2,
                            color: '#94a3b8'
                        },
                        grid: {
                            color: '#f1f5f9'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#475569',
                            font: { weight: '600' }
                        },
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>