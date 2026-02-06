<div class="main-content-wrapper body">
    <h1 align="center">Time Report Analysis</h1>

    <div style="background: #2a2b38; padding: 20px; border-radius: 10px; margin-bottom: 20px; color: white;">
        <form action="/timelaporan" method="GET" style="display: flex; gap: 20px; align-items: center; justify-content: center; flex-wrap: wrap;">
            
            <div style="display: flex; flex-direction: column;">
                <label>Report Type:</label>
                <select name="reportType" onchange="this.form.submit()" style="padding: 8px; border-radius: 5px; background: #1f2029; color: white; border: 1px solid #444;">
                    <option value="monthly" {{ $reportType == 'monthly' ? 'selected' : '' }}>Monthly</option>
                    <option value="yearly" {{ $reportType == 'yearly' ? 'selected' : '' }}>Yearly</option>
                    <option value="all_time" {{ $reportType == 'all_time' ? 'selected' : '' }}>All Time</option>
                </select>
            </div>

            @if($reportType == 'monthly')
            <div style="display: flex; flex-direction: column;">
                <label>Select Year:</label>
                <select name="year" onchange="this.form.submit()" style="padding: 8px; border-radius: 5px; background: #1f2029; color: white; border: 1px solid #444;">
                    @foreach($availableYears as $y)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endforeach
                    @if($availableYears->isEmpty())
                        <option value="{{ date('Y') }}">{{ date('Y') }}</option>
                    @endif
                </select>
            </div>
            @endif

            <div style="display: flex; flex-direction: column;">
                <label>Chart Type:</label>
                <select name="chartType" onchange="this.form.submit()" style="padding: 8px; border-radius: 5px; background: #1f2029; color: white; border: 1px solid #444;">
                    <option value="bar" {{ $chartType == 'bar' ? 'selected' : '' }}>Bar Chart</option>
                    <option value="line" {{ $chartType == 'line' ? 'selected' : '' }}>Line Graph</option>
                    <option value="pie" {{ $chartType == 'pie' ? 'selected' : '' }}>Pie Chart</option>
                </select>
            </div>

        </form>
    </div>

    <div style="background: white; padding: 20px; border-radius: 10px; height: 600px; width: 100%; position: relative;">
        <canvas id="timeReportChart"></canvas>
    </div>

    <!-- Chart.js CDN -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctx = document.getElementById('timeReportChart').getContext('2d');
        const reportData = @json($data);
        const chartType = '{{ $chartType }}';
        let labelText = 'Sales Report';
        if ('{{ $reportType }}' == 'monthly') labelText = 'Sales in {{ $year }}';
        else if ('{{ $reportType }}' == 'yearly') labelText = 'Annual Sales';
        else labelText = 'All Time Sales Trend';

        // Prepare data
        const labels = reportData.map(item => item.label);
        const totals = reportData.map(item => item.total);

        // Colors generator
        function generateColors(count) {
            const colors = [];
            for(let i=0; i<count; i++) {
                const hue = (i * 360) / count;
                colors.push(`hsla(${hue}, 70%, 60%, 0.7)`);
            }
            return colors;
        }

        const backgroundColors = generateColors(reportData.length);

        new Chart(ctx, {
            type: chartType,
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Sales (Rp)',
                    data: totals,
                    backgroundColor: chartType === 'pie' ? backgroundColors : 'rgba(75, 192, 192, 0.6)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1,
                    tension: 0.3 // for line chart smoothing
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    title: {
                        display: true,
                        text: labelText,
                        font: { size: 18 }
                    },
                    legend: {
                        display: chartType === 'pie'
                    }
                },
                scales: chartType !== 'pie' ? {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString();
                            }
                        }
                    }
                } : {}
            }
        });
    </script>
</div>
