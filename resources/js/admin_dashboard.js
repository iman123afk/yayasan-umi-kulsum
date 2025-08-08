// Lazy load Chart.js
async function initChart() {
    try {
        const Chart = await import('chart.js/auto');
        const ctx = document.getElementById('statistikChart')?.getContext('2d');
        if (!ctx) return;

        // Ambil data dari elemen JSON
        const statistikData = JSON.parse(document.getElementById('statistikData').textContent);
        
        let chart;

        // Data dari controller dengan pengecekan null
        const chartData = {
            day: {
                labels: statistikData.harian ? Object.keys(statistikData.harian) : [],
                data: statistikData.harian ? Object.values(statistikData.harian) : []
            },
            month: {
                labels: statistikData.bulanan ? Object.keys(statistikData.bulanan) : [],
                data: statistikData.bulanan ? Object.values(statistikData.bulanan) : []
            },
            year: {
                labels: statistikData.tahunan ? Object.keys(statistikData.tahunan) : [],
                data: statistikData.tahunan ? Object.values(statistikData.tahunan) : []
            }
        };

        // Fungsi untuk membuat chart
        function createChart(filterType = 'month') {
            if (chart) {
                chart.destroy();
            }

            const gradientFill = ctx.createLinearGradient(0, 0, 0, 400);
            gradientFill.addColorStop(0, 'rgba(37, 99, 235, 0.5)');
            gradientFill.addColorStop(1, 'rgba(37, 99, 235, 0.0)');

            chart = new Chart.default(ctx, {
                type: 'line',
                data: {
                    labels: chartData[filterType].labels,
                    datasets: [{
                        label: 'Jumlah Berita',
                        data: chartData[filterType].data,
                        fill: true,
                        backgroundColor: gradientFill,
                        borderColor: 'rgb(37, 99, 235)',
                        tension: 0.4,
                        borderWidth: 3,
                        pointRadius: 6,
                        pointBackgroundColor: '#fff',
                        pointBorderColor: 'rgb(37, 99, 235)',
                        pointBorderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: {
                        intersect: false,
                        mode: 'index'
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            padding: 12,
                            titleColor: '#fff',
                            titleFont: {
                                size: 14,
                                weight: 'bold'
                            },
                            bodyFont: {
                                size: 13
                            },
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    return `${context.parsed.y} Berita`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: 'rgba(0, 0, 0, 0.05)',
                                drawBorder: false
                            },
                            ticks: {
                                font: {
                                    size: 12
                                },
                                callback: function(value) {
                                    if (Number.isInteger(value)) {
                                        return value;
                                    }
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                font: {
                                    size: 12
                                }
                            }
                        }
                    }
                }
            });
        }

        // Initial chart load
        createChart('month');

        // Filter button functionality dengan debounce
        let timeout;
        document.querySelectorAll('[data-filter]').forEach(button => {
            button.addEventListener('click', function() {
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    document.querySelectorAll('[data-filter]').forEach(btn => {
                        btn.classList.remove('bg-blue-600', 'text-white');
                        btn.classList.add('text-gray-600', 'hover:bg-gray-200');
                    });
                    this.classList.remove('text-gray-600', 'hover:bg-gray-200');
                    this.classList.add('bg-blue-600', 'text-white');
                    createChart(this.dataset.filter);
                }, 100);
            });
        });
    } catch (error) {
        console.error('Error loading chart:', error);
    }
}

// Gunakan Intersection Observer untuk lazy loading
if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                initChart();
                observer.disconnect();
            }
        });
    }, {
        rootMargin: '50px'
    });

    const chartContainer = document.getElementById('statistikChart');
    if (chartContainer) {
        observer.observe(chartContainer);
    }
} else {
    // Fallback untuk browser yang tidak mendukung Intersection Observer
    document.addEventListener('DOMContentLoaded', initChart);
} 