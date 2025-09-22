const apiUrl = window.location.origin;
const queryString = window.location.search;
const urlParams = new URLSearchParams(queryString);

async function fetchData(url) {
    const response = await fetch(url);
    return response.json();
}

function getChartColorsArray(chartId) {
    var colors = $(chartId).attr("data-colors");
    var colors = JSON.parse(colors);
    return colors.map(function (value) {
        var newValue = value.replace(" ", "");
        if (newValue.indexOf("--") != -1) {
            var color = getComputedStyle(document.documentElement).getPropertyValue(
                newValue
            );
            if (color) return color;
        } else {
            return newValue;
        }
    });
}

$(document).ready(function () {
    const urlParams = new URLSearchParams(window.location.search);

    // Load tahun dropdown
    $.ajax({
        type: "get",
        url: apiUrl + "/surat/tahun",
        dataType: "Json",
        success: function (data) {
            var html = "<option>.:Pilih Tahun:.</option>";
            var menu = data["data"];
            for (var i = 0; i < menu.length; i++) {
                var sel = menu[i].tahun == urlParams.get("tahun") ? "selected" : "";
                html += `<option ${sel} value="${menu[i].tahun}">${menu[i].tahun}</option>`;
            }
            $("#tahun").html(html);
        },
    });

    // Load bulan dropdown
    $.ajax({
        type: "get",
        url: apiUrl + "/surat/bulan",
        dataType: "Json",
        success: function (data) {
            var html = "<option>.:Pilih Bulan:.</option>";
            var menu = data["data"];
            for (var i = 0; i < menu.length; i++) {
                var sel = menu[i].id == urlParams.get("bulan") ? "selected" : "";
                html += `<option ${sel} value="${menu[i].id}">${menu[i].bulan}</option>`;
            }
            $("#bulan").html(html);
        },
    });

    // Load chart data
    loadChartData();
});


var chart;

// Fungsi untuk mengambil data dari URL
async function fetchData(url) {
    const response = await fetch(url);
    return response.json();
}

// Fungsi untuk memproses data chart
function processData(data) {
    const jumlahTanggal = data.jumlah_tanggal.split(",");
    const daysInMonth = jumlahTanggal.length;

    const masukData = new Array(daysInMonth).fill(0);
    const keluarData = new Array(daysInMonth).fill(0);

    data.data.forEach((item) => {
        const index = parseInt(item.tanggal) - 1;
        if (index < daysInMonth) {
            masukData[index] = Math.round(parseFloat(item.masuk));
            keluarData[index] = Math.round(parseFloat(item.keluar));
        }
    });

    return { categories: jumlahTanggal, masukData, keluarData };
}

// Fungsi untuk membuat atau memperbarui chart
function updateChart(categories, masukData, keluarData) {
    var columnColors = getChartColorsArray("#column_chart");
    var options = {
        chart: {
            height: 350,
            type: "bar",
            toolbar: {
                show: false,
            },
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: "55%",
                endingShape: "rounded",
            },
        },
        dataLabels: {
            enabled: false,
        },
        stroke: {
            show: true,
            width: 2,
            colors: ["transparent"],
        },
        series: [
            {
                name: "Masuk",
                data: masukData,
            },
            {
                name: "Keluar",
                data: keluarData,
            },
        ],
        colors: columnColors,
        xaxis: {
            categories: categories,
        },
        yaxis: {
            title: {
                text: "Jumlah",
                style: {
                    fontWeight: "500",
                },
            },
            labels: {
                formatter: function (val) {
                    return Math.round(val);
                },
            },
        },
        grid: {
            borderColor: "#f1f1f1",
        },
        fill: {
            opacity: 1,
        },
        tooltip: {
            y: [
                {
                    title: {
                        formatter: function (val) {
                            return Math.round(val) + " (Masuk)";
                        },
                    },
                },
                {
                    title: {
                        formatter: function (val) {
                            return Math.round(val) + " (Keluar)";
                        },
                    },
                },
            ],
        },
    };

    if (chart) {
        chart.updateOptions(options);
    } else {
        chart = new ApexCharts(document.querySelector("#column_chart"), options);
        chart.render();
    }
}

async function loadChartData() {
    const urlParams = new URLSearchParams(window.location.search);
    const bulan = urlParams.get("bulan");
    const tahun = urlParams.get("tahun");

    let url = apiUrl + "/surat/grafikHariInstansiAll";
    if (bulan && tahun) {
        url += `?bulan=${bulan}&tahun=${tahun}`;
    }

    try {
        const data = await fetchData(url);
        const { categories, masukData, keluarData } = processData(data);
        updateChart(categories, masukData, keluarData);
    } catch (error) {
        console.error("Error loading chart data:", error);
    }
}