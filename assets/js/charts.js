(() => {
  if (typeof Chart === "undefined") return;

  function buildLineChart(canvasId, labels, data) {
    const el = document.getElementById(canvasId);
    if (!el) return;
    const ctx = el.getContext("2d");
    new Chart(ctx, {
      type: "line",
      data: {
        labels,
        datasets: [
          {
            label: "Asistencias",
            data,
            borderColor: "#3b82f6",
            backgroundColor: "rgba(59,130,246,.15)",
            tension: 0.35,
            fill: true,
          },
        ],
      },
      options: {
        responsive: true,
        plugins: { legend: { display: true } },
        scales: { y: { beginAtZero: true } },
      },
    });
  }

  document.addEventListener("DOMContentLoaded", () => {
    const data = window.DASHBOARD_DATA || null;
    if (!data) return;
    buildLineChart("monthlyAttendanceChart", data.monthLabels || [], data.monthValues || []);
  });
})();
