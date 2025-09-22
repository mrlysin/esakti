/*
Template Name: Minia - Admin & Dashboard Template
Author: Themesbrand
Website: https://themesbrand.com/
Contact: themesbrand@gmail.com
File: Dashboard Init Js File
*/
// URL API Anda
const apiUrl = window.location.origin; // Ganti dengan URL API Anda yang sebenarnya
const queryString = window.location.search;
const urlParams = new URLSearchParams(queryString);

$.ajax({
    type: 'get',
    url: apiUrl + "/surat/tahun",
    dataType: 'Json',
    success: function (data) {
        var html = '<option>.:Pilih Tahun:.</option>';
        var i;
        var menu = data['data'];
        for (i = 0; i < menu.length; i++) {
            if (menu[i].tahun == urlParams.get('tahun')) {
                sel = 'selected';
            } else {
                sel = '';
            }
            html += "<option " + sel + " value=" + menu[i].tahun + ">" + menu[i].tahun + "</option>";
        }
        $('#tahun').html(html);
    }
});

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

function formatData(data) {
    const months = [
        "januari",
        "februari",
        "maret",
        "april",
        "mei",
        "juni",
        "juli",
        "agustus",
        "september",
        "oktober",
        "november",
        "desember",
    ];
    return data.map((item) => ({
        name: item.kategori === "1" ? "Surat Masuk" : "Surat Keluar",
        data: months.map((month) => parseInt(item[month])),
    }));
}

async function grafikOpd() {
    var jenis = $('#jenis').val()
    if (urlParams.get('tahun') == null) {
        newUrl = apiUrl + "/surat/grafikBulan?jenis=" + jenis;
        th = '';
    } else {
        newUrl = apiUrl + "/surat/grafikBulan?jenis=" + jenis + "&tahun=" + urlParams.get('tahun');
        th = urlParams.get('tahun');
    }

    try {
        const rawData = await fetchData(newUrl);
        const formattedData = formatData(rawData);

        var barchartColors = getChartColorsArray("#grafikOpd");

        var options = {
            chart: {
                height: 400,
                type: "bar",
                toolbar: {
                    show: false,
                },
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: "45%",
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
            series: formattedData,
            colors: barchartColors,
            xaxis: {
                categories: [
                    "Jan",
                    "Feb",
                    "Mar",
                    "Apr",
                    "Mei",
                    "Jun",
                    "Jul",
                    "Agu",
                    "Sep",
                    "Oct",
                    "Nov",
                    "Des",
                ],
                labels: {
                    rotate: -45,
                },
            },
            yaxis: {
                title: {
                    text: "Jumlah",
                    style: {
                        fontWeight: "500",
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
                y: {
                    formatter: function (val) {
                        return val + " Surat";
                    },
                },
            },
        };

        var chart = new ApexCharts(
            document.querySelector("#grafikOpd"),
            options
        );
        chart.render();
    } catch (error) {
        console.error("Error fetching or processing data:", error);
    }
}

// Panggil fungsi untuk membuat grafik
grafikOpd();
