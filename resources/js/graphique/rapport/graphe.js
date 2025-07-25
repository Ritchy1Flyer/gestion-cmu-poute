import ApexCharts from "apexcharts";

document.addEventListener("DOMContentLoaded", initCharts);
document.addEventListener("livewire:navigated", initCharts);

function initCharts() {
    // Graphique évolution adhérents
    const adherentsData = window.evolutionAdherents || [];
    if (adherentsData.length > 0) {
        const adherentsChart = new ApexCharts(
            document.querySelector("#chart-adherents"),
            {
                chart: {
                    type: "line",
                    height: 300,
                    toolbar: { show: false },
                },
                series: [
                    {
                        name: "Adhérents",
                        data: adherentsData.map((item) => item.count),
                    },
                ],
                xaxis: {
                    categories: adherentsData.map((item) => item.date),
                },
                colors: ["#206bc4"],
                stroke: {
                    curve: "smooth",
                    width: 3,
                },
            }
        );
        adherentsChart.render();
    }

    // Graphique évolution bénéficiaires
    const beneficiairesData = window.evolutionBeneficiaires || [];
    if (beneficiairesData.length > 0) {
        const beneficiairesChart = new ApexCharts(
            document.querySelector("#chart-beneficiaires"),
            {
                chart: {
                    type: "line",
                    height: 300,
                    toolbar: { show: false },
                },
                series: [
                    {
                        name: "Bénéficiaires",
                        data: beneficiairesData.map((item) => item.count),
                    },
                ],
                xaxis: {
                    categories: beneficiairesData.map((item) => item.date),
                },
                colors: ["#10b981"],
                stroke: {
                    curve: "smooth",
                    width: 3,
                },
            }
        );
        beneficiairesChart.render();
    }

    // Graphique prestations par type
    const prestationsData = window.prestationsParType || [];
    const prestationsContainer = document.querySelector("#chart-prestations");

    if (prestationsData.length > 0 && prestationsContainer) {
        prestationsContainer.innerHTML = "";
        const prestationsChart = new ApexCharts(prestationsContainer, {
            chart: {
                type: "donut",
                height: 300,
                animations: {
                    enabled: true,
                    easing: "easeinout",
                    speed: 800,
                },
            },
            series: prestationsData.map((item) => parseInt(item.count)),
            labels: prestationsData.map((item) => item.type),
            colors: prestationsData.map((item) => item.color),
            legend: {
                position: "bottom",
                fontSize: "14px",
                markers: {
                    width: 12,
                    height: 12,
                },
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: "60%",
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: "Total",
                                fontSize: "16px",
                                fontWeight: 600,
                                color: "#373d3f",
                                formatter: function (w) {
                                    return w.globals.seriesTotals.reduce(
                                        (a, b) => a + b,
                                        0
                                    );
                                },
                            },
                            value: {
                                show: true,
                                fontSize: "24px",
                                fontWeight: 600,
                                color: "#373d3f",
                            },
                        },
                    },
                },
            },
            dataLabels: {
                enabled: true,
                formatter: (val) => `${Math.round(val)}%`,
                style: {
                    fontSize: "12px",
                    fontWeight: "bold",
                },
            },
            tooltip: {
                y: {
                    formatter: (val) => `${val} prestations`,
                },
            },
            responsive: [
                {
                    breakpoint: 480,
                    options: {
                        chart: {
                            height: 250,
                        },
                        legend: {
                            position: "bottom",
                        },
                    },
                },
            ],
        });
        prestationsChart.render();
    } else if (prestationsContainer) {
        prestationsContainer.innerHTML = `<div class="text-center text-muted py-5"><p>Aucune prestation trouvée pour cette période</p></div>`;
    }
}
