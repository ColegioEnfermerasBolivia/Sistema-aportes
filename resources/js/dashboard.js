import Chart from 'chart.js/auto';

const aportesMensualesCanvas = document.getElementById('graficoAportesMensuales');

if (aportesMensualesCanvas) {
    const aportesPorMes = JSON.parse(aportesMensualesCanvas.dataset.chartData);
    const nombresMeses = [
        'ENE',
        'FEB',
        'MAR',
        'ABR',
        'MAY',
        'JUN',
        'JUL',
        'AGO',
        'SEP',
        'OCT',
        'NOV',
        'DIC'
    ];
    const totalesPorMes = nombresMeses.map((mes, indice) => {
        const numeroMes = indice + 1;
        return aportesPorMes[numeroMes]
            ? Number(aportesPorMes[numeroMes].total)
            : 0;
    });

    new Chart(aportesMensualesCanvas, {
        type: 'bar',
        data: {
            labels: nombresMeses,
            datasets: [
                {
                    label: 'Aportes verificados',
                    data: totalesPorMes,
                    backgroundColor: '#2563eb',
                    borderColor: '#2563eb',
                    borderWidth: 1,
                    borderRadius: 4
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function (valor) {
                            return 'Bs. ' + valor.toLocaleString('es-BO');
                        }
                    }
                }
            },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: function (contexto) {
                            return 'Bs. ' +
                                Number(contexto.raw)
                                    .toLocaleString('es-BO', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    });
                        }
                    }
                }
            }
        }
    });
}

const afiliadasPorColegioCanvas = document.getElementById('graficoAfiliadasColegio');

if (afiliadasPorColegioCanvas) {
    const afiliadasPorColegio = JSON.parse(afiliadasPorColegioCanvas.dataset.chartData);
    const nombresColegios = afiliadasPorColegio.map(
        item => item.colegio?.nombre ?? 'Sin colegio');
    const cantidadesAfiliadas = afiliadasPorColegio.map(
        item => Number(item.total));

    new Chart(afiliadasPorColegioCanvas, {
        type: 'bar',
        data: {
            labels: nombresColegios,
            datasets: [
                {
                    label: 'Afiliadas',
                    data: cantidadesAfiliadas,
                    backgroundColor: '#7c3aed',
                    borderColor: '#7c3aed',
                    borderWidth: 1,
                    borderRadius: 4
                }
            ]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                },
                y: {
                    ticks: {
                        font: { size: 10 }
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function (contexto) {
                            return Number(contexto.raw)
                                .toLocaleString('es-BO')
                                + ' afiliadas';
                        }
                    }
                }
            }
        }
    });
}

const aportesColegioCanvas = document.getElementById('graficoAportesColegio');

if (aportesColegioCanvas) {
    const aportesPorColegio = JSON.parse(aportesColegioCanvas.dataset.chartData);
    const nombresColegios = aportesPorColegio.map(
        item => item.colegio ?? 'Sin colegio');
    const totalesAportesColegio = aportesPorColegio.map(
        item => Number(item.total));

    new Chart(aportesColegioCanvas, {
        type: 'bar',
        data: {
            labels: nombresColegios,
            datasets: [
                {
                    label: 'Aportes verificados',
                    data: totalesAportesColegio,
                    backgroundColor: '#ea580c',
                    borderColor: '#ea580c',
                    borderWidth: 1,
                    borderRadius: 4
                }
            ]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: {
                        callback: function (valor) {
                            return 'Bs. ' +
                                Number(valor).toLocaleString('es-BO');
                        }
                    }
                },
                y: {
                    ticks: {
                        font: { size: 10 }
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    callbacks: {
                        label: function (contexto) {
                            return 'Bs. ' +
                                Number(contexto.raw)
                                    .toLocaleString('es-BO', {
                                        minimumFractionDigits: 2,
                                        maximumFractionDigits: 2
                                    });
                        }
                    }
                }
            }
        }
    });
}
