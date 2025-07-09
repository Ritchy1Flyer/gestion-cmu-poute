import ApexCharts from "apexcharts";

document.addEventListener("DOMContentLoaded", () => {
    const chartData = window.chartData; // Récupéré depuis un <script> global

    const chartElement = document.getElementById("chart-users-data");
    if (!chartElement || !ApexCharts) return;

    const chart = new ApexCharts(chartElement, {
        chart: {
            type: "area",
            fontFamily: "inherit",
            height: 240,
            parentHeightOffset: 0,
            toolbar: {
                show: false,
            },
            animations: {
                enabled: false,
            },
        },
        dataLabels: {
            enabled: false,
        },
        fill: {
            opacity: 0.16,
            type: "solid",
        },
        stroke: {
            width: 2,
            lineCap: "round",
            curve: "smooth",
        },
        series: [
            {
                name: "Utilisateurs",
                data: chartData.values,
            },
        ],
        tooltip: {
            theme: "dark",
        },
        grid: {
            padding: {
                top: -20,
                right: 0,
                left: -4,
                bottom: -4,
            },
            strokeDashArray: 4,
            xaxis: {
                lines: {
                    show: true,
                },
            },
        },
        xaxis: {
            labels: {
                padding: 0,
            },
            tooltip: {
                enabled: false,
            },
            axisBorder: {
                show: false,
            },
            categories: chartData.labels,
        },
        yaxis: {
            labels: {
                padding: 4,
            },
        },
        colors: ["#2fb344"],
        legend: {
            show: false,
        },
    });

    chart.render();
});
