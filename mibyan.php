<?php
session_start();
if (empty($_SESSION["user_id"])) {
    header("location:page1.php");
    exit;
}

$labels = $_SESSION['jour_b'] ?? [];
$data = $_SESSION['tr_trading'] ?? [];
$total = count($labels);
$view = 100; 
$startIndex = max(0, $total - $view);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Graphique Trading</title>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-zoom"></script>
  <style>
    body {
      background-color: #121212;
      color: white;
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 20px;
    }
    .chart-container {
      width: 100%;
      height: 90vh;
    }
    .controls {
      margin: 15px 0;
      display: flex;
      gap: 10px;
    }
    button {
      background: #333;
      color: white;
      border: none;
      padding: 8px 15px;
      border-radius: 5px;
      cursor: pointer;
    }
    button:hover {
      background: #555;
    }
  </style>
</head>
<body>

  <a href="index.php"><button>Accueil</button></a>
  <div class="controls">
    <button id="zoomIn">Zoom +</button>
    <button id="zoomOut">Zoom -</button>
    <button id="resetZoom">Réinitialiser</button>
  </div>

  <div class="chart-container">
    <canvas id="tradingChart"></canvas>
  </div>

  <script>
    const labels = <?php echo json_encode($labels); ?>;
    const data = <?php echo json_encode($data); ?>;
    const total = labels.length;
    const start = <?php echo $startIndex; ?>;
    const end = total;


    const ctx = document.getElementById("tradingChart").getContext("2d")

    const chart = new Chart(ctx, {
      type: "line",
      data: {
        labels: labels,
        datasets: [{
          label: "Prix",
          data: data,
          borderWidth: 1,
          tension: 0.1,
          fill: false,
          pointRadius: 0,
          segment: {
            borderColor: ctx => ctx.p0.parsed.y < ctx.p1.parsed.y ? "#0f0" : "#f00"
          }
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        animation: false,
        scales: {
          x: {
            min: start,
            max: end,
            ticks: {
              color: "#aaa",
              autoSkip: false
            },
            grid: { color: "rgba(255,255,255,0.1)" }
          },
          y: {
            ticks: { color: "#aaa" },
            grid: { color: "rgba(255,255,255,0.1)" }
          }
        },
        plugins: {
          legend: {
            labels: { color: "white" }
          },
          tooltip: {
            backgroundColor: "rgba(0,0,0,0.8)",
            titleColor: "lime",
            bodyColor: "white",
            callbacks: {
              label: ctx => ctx.parsed.y.toFixed(2)
            }
          },
          zoom: {
            pan: {
              enabled: false // pan يدوي
            },
            zoom: {
              wheel: { enabled: true },
              pinch: { enabled: true },
              mode: "x"
            },
            limits: {
              x: { min: 0, max: total }
            }
          }
        }
      }
    })

    
    let isDragging = false
    let startX = 0

    const canvas = document.getElementById("tradingChart")

    canvas.addEventListener("mousedown", (e) => {
      if (e.button === 0) { 
        isDragging = true
        startX = e.clientX
      }
    })

    canvas.addEventListener("mouseup", () => {
      isDragging = false
    })

    canvas.addEventListener("mouseleave", () => {
      isDragging = false
    })

    canvas.addEventListener("mousemove", (e) => {
      if (!isDragging) return
      const deltaX = e.clientX - startX;
      startX = e.clientX;
      chart.pan({ x: -deltaX }, undefined, "default")
    })

  
    canvas.addEventListener("contextmenu", e => e.preventDefault())


    document.getElementById("zoomIn").addEventListener("click", () => chart.zoom(1.5))
    document.getElementById("zoomOut").addEventListener("click", () => chart.zoom(0.5))
    document.getElementById("resetZoom").addEventListener("click", () => chart.resetZoom())
  </script>

</body>
</html>
