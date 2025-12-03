<?php
$labels = isset($_GET['jour_b']) ? explode(',', $_GET['jour_b']) : [];
$data = isset($_GET['tr_trading']) ? array_map('floatval', explode(',', $_GET['tr_trading'])) : [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Trading Chart</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    body { background: #111; color: #fff; font-family: sans-serif; text-align: center; }
  </style>
</head>
<body>
    <a href="index.php">
        <button>home</button>
    </a>
<h2>Trading P&L Chart</h2>
<canvas id="myChart"></canvas>

<script >
  const labels = <?php echo json_encode($labels); ?>;
const data = <?php echo json_encode($data); ?>;

  const ctx = document.getElementById('myChart').getContext('2d')
  
const myChart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: labels,
        datasets: [{
            label: 'Profit & Loss',
            data: data,
            borderColor: 'lime',
            segment: {
                borderColor: ctx => ctx.p1.parsed.y >= 0 ? 'lime' : 'red',
                backgroundColor: ctx => ctx.p1.parsed.y >= 0 ? 'rgba(0,255,0,0.2)' : 'rgba(255,0,0,0.2)'
            },
            tension: 0.4,
            borderWidth: 2,
            pointRadius: 3,
            fill: true,
            backgroundColor: (ctx) => {
                const gradient = ctx.chart.ctx.createLinearGradient(0, 0, 0, 400);
                gradient.addColorStop(0, 'rgba(0,255,0,0.3)');
                gradient.addColorStop(1, 'rgba(255,0,0,0.1)');
                return gradient;
            }
        }]
    },
    options: {
        scales: {
            y: {
                beginAtZero: false,
                ticks: {
                    color: '#fff'
                }
            },
            x: {
                ticks: {
                    color: '#fff'
                }
            }
        },
        plugins: {
            legend: {
                labels: {
                    color: '#fff'
                }
            }
        }
    }
})

</script>


</body>
</html>