import ApexCharts from "apexcharts";

document.addEventListener("DOMContentLoaded", function () {
    // Récupération des données envoyées par Laravel via Blade
    const cotisationsData = window.cotisationsChartData ?? [
        { mois: "Jan", montant: 180000 },
        { mois: "Fév", montant: 220000 },
        { mois: "Mar", montant: 195000 },
        { mois: "Avr", montant: 240000 },
        { mois: "Mai", montant: 210000 },
        { mois: "Juin", montant: 260000 },
    ];

    const options = {
        chart: {
            type: "area",
            height: 300,
            toolbar: { show: false },
            zoom: { enabled: false },
        },
        series: [
            {
                name: "Cotisations (FCFA)",
                data: cotisationsData.map((item) => item.montant),
            },
        ],
        xaxis: {
            categories: cotisationsData.map((item) => item.mois),
            labels: { style: { colors: "#6c757d" } },
        },
        yaxis: {
            labels: {
                formatter: (value) =>
                    new Intl.NumberFormat("fr-FR").format(value) + " FCFA",
                style: { colors: "#6c757d" },
            },
        },
        colors: ["#2fb344"],
        fill: {
            type: "gradient",
            gradient: {
                shadeIntensity: 1,
                opacityFrom: 0.7,
                opacityTo: 0.3,
                stops: [0, 100],
            },
        },
        stroke: {
            curve: "smooth",
            width: 2,
        },
        grid: {
            borderColor: "#e9ecef",
            strokeDashArray: 4,
        },
        tooltip: {
            y: {
                formatter: (value) =>
                    new Intl.NumberFormat("fr-FR").format(value) + " FCFA",
            },
        },
        dataLabels: {
            enabled: false,
        },
    };

    const chart = new ApexCharts(
        document.querySelector("#chart-cotisations"),
        options
    );
    chart.render();
});
