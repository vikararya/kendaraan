
<div class="container">

    <h3>Dashboard Pemakaian Kendaraan</h3>

    <canvas id="usageChart" height="120"></canvas>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('usageChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($months) !!},
            datasets: [{
                label: "Jumlah Pemakaian",
                data: {!! json_encode($totals) !!},
                borderWidth: 1
            }]
        }
    });
</script>

