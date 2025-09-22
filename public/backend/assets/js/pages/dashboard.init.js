/*
Template Name: Minia - Admin & Dashboard Template
Author: Themesbrand
Website: https://themesbrand.com/
Contact: themesbrand@gmail.com
File: Dashboard Init Js File
*/
// URL API Anda
const apiUrl = window.location.origin; // Ganti dengan URL API Anda yang sebenarnya
// get colors array from the string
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

//  MINI CHART

// mini-1

var minichart1Colors = getChartColorsArray("#mini-chart1");

// URL data JSON
// const url = "https://srikandi.me/surat/grafikBulan";const rawData = await fetchData(apiUrl + "/surat/grafikBulan");

fetch(apiUrl + "/surat/grafikBulan")
  .then((response) => response.json())
  .then((data) => {
    // Mengambil data dari kategori 1 untuk dijadikan sebagai series data
    const kategori1 = data.find((item) => item.kategori === "1");

    const seriesData = [
      parseInt(kategori1.januari),
      parseInt(kategori1.februari),
      parseInt(kategori1.maret),
      parseInt(kategori1.april),
      parseInt(kategori1.mei),
      parseInt(kategori1.juni),
      parseInt(kategori1.juli),
      parseInt(kategori1.agustus),
      parseInt(kategori1.september),
      parseInt(kategori1.oktober),
      parseInt(kategori1.november),
      parseInt(kategori1.desember),
    ];

    var minichart1Colors = getChartColorsArray("#mini-chart1");
    var options = {
      series: [
        {
          data: seriesData,
        },
      ],
      chart: {
        type: "line",
        height: 50,
        sparkline: {
          enabled: true,
        },
      },
      colors: minichart1Colors,
      stroke: {
        curve: "smooth",
        width: 2,
      },
      tooltip: {
        fixed: {
          enabled: false,
        },
        x: {
          show: false,
        },
        y: {
          title: {
            formatter: function (seriesName) {
              return "";
            },
          },
          formatter: function (val) {
            return val.toFixed(0);
          },
        },
        marker: {
          show: false,
        },
      },
    };

    var chart = new ApexCharts(document.querySelector("#mini-chart1"), options);
    chart.render();
  })
  .catch((error) => {
    console.error("Error fetching data:", error);
  });

// var minichart1Colors = getChartColorsArray("#mini-chart1");
// var options = {
//   series: [
//     {
//       data: [2, 10, 18, 22, 36, 15, 47, 75, 65, 19, 14, 2, 47, 42, 15],
//     },
//   ],
//   chart: {
//     type: "line",
//     height: 50,
//     sparkline: {
//       enabled: true,
//     },
//   },
//   colors: minichart1Colors,
//   stroke: {
//     curve: "smooth",
//     width: 2,
//   },
//   tooltip: {
//     fixed: {
//       enabled: false,
//     },
//     x: {
//       show: false,
//     },
//     y: {
//       title: {
//         formatter: function (seriesName) {
//           return "";
//         },
//       },
//     },
//     marker: {
//       show: false,
//     },
//   },
// };

// var chart = new ApexCharts(document.querySelector("#mini-chart1"), options);
// chart.render();

// mini-2

var minichart1Colors = getChartColorsArray("#mini-chart2");

// URL data JSON
// const url = "https://srikandi.me/surat/grafikBulan";const rawData = await fetchData(apiUrl + "/surat/grafikBulan");

fetch(apiUrl + "/surat/grafikBulan")
  .then((response) => response.json())
  .then((data) => {
    // Mengambil data dari kategori 1 untuk dijadikan sebagai series data
    const kategori1 = data.find((item) => item.kategori === "2");

    const seriesData = [
      parseInt(kategori1.januari),
      parseInt(kategori1.februari),
      parseInt(kategori1.maret),
      parseInt(kategori1.april),
      parseInt(kategori1.mei),
      parseInt(kategori1.juni),
      parseInt(kategori1.juli),
      parseInt(kategori1.agustus),
      parseInt(kategori1.september),
      parseInt(kategori1.oktober),
      parseInt(kategori1.november),
      parseInt(kategori1.desember),
    ];

    var minichart2Colors = getChartColorsArray("#mini-chart2");
    var options = {
      series: [
        {
          data: seriesData,
        },
      ],
      chart: {
        type: "line",
        height: 50,
        sparkline: {
          enabled: true,
        },
      },
      colors: minichart2Colors,
      stroke: {
        curve: "smooth",
        width: 2,
      },
      tooltip: {
        fixed: {
          enabled: false,
        },
        x: {
          show: false,
        },
        y: {
          title: {
            formatter: function (seriesName) {
              return "";
            },
          },
        },
        marker: {
          show: false,
        },
      },
    };

    var chart = new ApexCharts(document.querySelector("#mini-chart2"), options);
    chart.render();
  })
  .catch((error) => {
    console.error("Error fetching data:", error);
  });

// var minichart2Colors = getChartColorsArray("#mini-chart2");
// var options = {
//   series: [
//     {
//       data: [15, 42, 47, 2, 14, 19, 65, 75, 47, 15, 42, 47, 2, 14, 12],
//     },
//   ],
//   chart: {
//     type: "line",
//     height: 50,
//     sparkline: {
//       enabled: true,
//     },
//   },
//   colors: minichart2Colors,
//   stroke: {
//     curve: "smooth",
//     width: 2,
//   },
//   tooltip: {
//     fixed: {
//       enabled: false,
//     },
//     x: {
//       show: false,
//     },
//     y: {
//       title: {
//         formatter: function (seriesName) {
//           return "";
//         },
//       },
//     },
//     marker: {
//       show: false,
//     },
//   },
// };

// var chart = new ApexCharts(document.querySelector("#mini-chart2"), options);
// chart.render();

// mini-3

var minichart3Colors = getChartColorsArray("#mini-chart3");

// URL data JSON
fetch(apiUrl + "/surat/grafikBulan")
  .then((response) => response.json())
  .then((data) => {
    // Mengambil data dari kategori 1 dan kategori 2
    const kategori1 = data.find((item) => item.kategori === "3");

    // Menggabungkan data dari kategori 1 dan kategori 2
    const seriesData = [
      parseInt(kategori1.januari),
      parseInt(kategori1.februari),
      parseInt(kategori1.maret),
      parseInt(kategori1.april),
      parseInt(kategori1.mei),
      parseInt(kategori1.juni),
      parseInt(kategori1.juli),
      parseInt(kategori1.agustus),
      parseInt(kategori1.september),
      parseInt(kategori1.oktober),
      parseInt(kategori1.november),
      parseInt(kategori1.desember),
    ];

    var minichart3Colors = getChartColorsArray("#mini-chart3");
    var options = {
      series: [
        {
          data: seriesData,
        },
      ],
      chart: {
        type: "line",
        height: 50,
        sparkline: {
          enabled: true,
        },
      },
      colors: minichart3Colors,
      stroke: {
        curve: "smooth",
        width: 2,
      },
      tooltip: {
        fixed: {
          enabled: false,
        },
        x: {
          show: false,
        },
        y: {
          title: {
            formatter: function (seriesName) {
              return "";
            },
          },
          formatter: function (val) {
            return val.toFixed(0);
          },
        },
        marker: {
          show: false,
        },
      },
    };

    var chart = new ApexCharts(document.querySelector("#mini-chart3"), options);
    chart.render();
  })
  .catch((error) => {
    console.error("Error fetching data:", error);
  });
// var minichart3Colors = getChartColorsArray("#mini-chart3");
// var options = {
//   series: [
//     {
//       data: [12, 3, 8],
//     },
//   ],
//   chart: {
//     type: "line",
//     height: 50,
//     sparkline: {
//       enabled: true,
//     },
//   },
//   colors: minichart3Colors,
//   stroke: {
//     curve: "smooth",
//     width: 2,
//   },
//   tooltip: {
//     fixed: {
//       enabled: false,
//     },
//     x: {
//       show: false,
//     },
//     y: {
//       title: {
//         formatter: function (seriesName) {
//           return "";
//         },
//       },
//     },
//     marker: {
//       show: false,
//     },
//   },
// };

// var chart = new ApexCharts(document.querySelector("#mini-chart3"), options);
// chart.render();

// mini-4
var minichart4Colors = getChartColorsArray("#mini-chart4");

// URL data JSON
fetch(apiUrl + "/surat/grafikBulan")
  .then((response) => response.json())
  .then((data) => {
    // Mengambil data dari kategori 1 dan kategori 2
    const kategori1 = data.find((item) => item.kategori === "4");
    // const kategori2 = data.find((item) => item.kategori === "4");

    // Menggabungkan data dari kategori 1 dan kategori 2
    const seriesData = [
      parseInt(kategori1.januari),
      parseInt(kategori1.februari),
      parseInt(kategori1.maret),
      parseInt(kategori1.april),
      parseInt(kategori1.mei),
      parseInt(kategori1.juni),
      parseInt(kategori1.juli),
      parseInt(kategori1.agustus),
      parseInt(kategori1.september),
      parseInt(kategori1.oktober),
      parseInt(kategori1.november),
      parseInt(kategori1.desember),
    ];

    var minichart4Colors = getChartColorsArray("#mini-chart4");
    var options = {
      series: [
        {
          data: seriesData,
        },
      ],
      chart: {
        type: "line",
        height: 50,
        sparkline: {
          enabled: true,
        },
      },
      colors: minichart4Colors,
      stroke: {
        curve: "smooth",
        width: 2,
      },
      tooltip: {
        fixed: {
          enabled: false,
        },
        x: {
          show: false,
        },
        y: {
          title: {
            formatter: function (seriesName) {
              return "";
            },
          },
        },
        marker: {
          show: false,
        },
      },
    };

    var chart = new ApexCharts(document.querySelector("#mini-chart4"), options);
    chart.render();
  })
  .catch((error) => {
    console.error("Error fetching data:", error);
  });
// var options = {
//   series: [
//     {
//       data: [47, 42, 15],
//     },
//   ],
//   chart: {
//     type: "line",
//     height: 50,
//     sparkline: {
//       enabled: true,
//     },
//   },
//   colors: minichart4Colors,
//   stroke: {
//     curve: "smooth",
//     width: 2,
//   },
//   tooltip: {
//     fixed: {
//       enabled: false,
//     },
//     x: {
//       show: false,
//     },
//     y: {
//       title: {
//         formatter: function (seriesName) {
//           return "";
//         },
//       },
//     },
//     marker: {
//       show: false,
//     },
//   },
// };

// var chart = new ApexCharts(document.querySelector("#mini-chart4"), options);
// chart.render();

//
// Wallet Balance
//

// mini-5
var minichart4Colors = getChartColorsArray("#mini-chart5");

// URL data JSON
fetch(apiUrl + "/surat/grafikBulan")
  .then((response) => response.json())
  .then((data) => {
    // Mengambil data dari kategori 1 dan kategori 2
    const kategori1 = data.find((item) => item.kategori === "5");
    // const kategori2 = data.find((item) => item.kategori === "4");

    // Menggabungkan data dari kategori 1 dan kategori 2
    const seriesData = [
      parseInt(kategori1.januari),
      parseInt(kategori1.februari),
      parseInt(kategori1.maret),
      parseInt(kategori1.april),
      parseInt(kategori1.mei),
      parseInt(kategori1.juni),
      parseInt(kategori1.juli),
      parseInt(kategori1.agustus),
      parseInt(kategori1.september),
      parseInt(kategori1.oktober),
      parseInt(kategori1.november),
      parseInt(kategori1.desember),
    ];

    var minichart4Colors = getChartColorsArray("#mini-chart5");
    var options = {
      series: [
        {
          data: seriesData,
        },
      ],
      chart: {
        type: "line",
        height: 50,
        sparkline: {
          enabled: true,
        },
      },
      colors: minichart4Colors,
      stroke: {
        curve: "smooth",
        width: 2,
      },
      tooltip: {
        fixed: {
          enabled: false,
        },
        x: {
          show: false,
        },
        y: {
          title: {
            formatter: function (seriesName) {
              return "";
            },
          },
          formatter: function (val) {
            return val.toFixed(0);
          },
        },
        marker: {
          show: false,
        },
      },
    };

    var chart = new ApexCharts(document.querySelector("#mini-chart5"), options);
    chart.render();
  })
  .catch((error) => {
    console.error("Error fetching data:", error);
  });

// mini-6
var minichart4Colors = getChartColorsArray("#mini-chart6");

// URL data JSON
fetch(apiUrl + "/surat/grafikBulan")
  .then((response) => response.json())
  .then((data) => {
    // Mengambil data dari kategori 1 dan kategori 2
    const kategori1 = data.find((item) => item.kategori === "6");
    // const kategori2 = data.find((item) => item.kategori === "4");

    // Menggabungkan data dari kategori 1 dan kategori 2
    const seriesData = [
      parseInt(kategori1.januari),
      parseInt(kategori1.februari),
      parseInt(kategori1.maret),
      parseInt(kategori1.april),
      parseInt(kategori1.mei),
      parseInt(kategori1.juni),
      parseInt(kategori1.juli),
      parseInt(kategori1.agustus),
      parseInt(kategori1.september),
      parseInt(kategori1.oktober),
      parseInt(kategori1.november),
      parseInt(kategori1.desember),
    ];

    var minichart4Colors = getChartColorsArray("#mini-chart6");
    var options = {
      series: [
        {
          data: seriesData,
        },
      ],
      chart: {
        type: "line",
        height: 50,
        sparkline: {
          enabled: true,
        },
      },
      colors: minichart4Colors,
      stroke: {
        curve: "smooth",
        width: 2,
      },
      tooltip: {
        fixed: {
          enabled: false,
        },
        x: {
          show: false,
        },
        y: {
          title: {
            formatter: function (seriesName) {
              return "";
            },
          },
          formatter: function (val) {
            return val.toFixed(0);
          },
        },
        marker: {
          show: false,
        },
      },
    };

    var chart = new ApexCharts(document.querySelector("#mini-chart6"), options);
    chart.render();
  })
  .catch((error) => {
    console.error("Error fetching data:", error);
  });

// mini-7
var minichart4Colors = getChartColorsArray("#mini-chart7");

// URL data JSON
fetch(apiUrl + "/surat/grafikBulan")
  .then((response) => response.json())
  .then((data) => {
    // Mengambil data dari kategori 1 dan kategori 2
    const kategori1 = data.find((item) => item.kategori === "7");
    // const kategori2 = data.find((item) => item.kategori === "4");

    // Menggabungkan data dari kategori 1 dan kategori 2
    const seriesData = [
      parseInt(kategori1.januari),
      parseInt(kategori1.februari),
      parseInt(kategori1.maret),
      parseInt(kategori1.april),
      parseInt(kategori1.mei),
      parseInt(kategori1.juni),
      parseInt(kategori1.juli),
      parseInt(kategori1.agustus),
      parseInt(kategori1.september),
      parseInt(kategori1.oktober),
      parseInt(kategori1.november),
      parseInt(kategori1.desember),
    ];

    var minichart4Colors = getChartColorsArray("#mini-chart7");
    var options = {
      series: [
        {
          data: seriesData,
        },
      ],
      chart: {
        type: "line",
        height: 50,
        sparkline: {
          enabled: true,
        },
      },
      colors: minichart4Colors,
      stroke: {
        curve: "smooth",
        width: 2,
      },
      tooltip: {
        fixed: {
          enabled: false,
        },
        x: {
          show: false,
        },
        y: {
          title: {
            formatter: function (seriesName) {
              return "";
            },
          },
          formatter: function (val) {
            return val.toFixed(0);
          },
        },
        marker: {
          show: false,
        },
      },
    };

    var chart = new ApexCharts(document.querySelector("#mini-chart7"), options);
    chart.render();
  })
  .catch((error) => {
    console.error("Error fetching data:", error);
  });

// mini-8
var minichart4Colors = getChartColorsArray("#mini-chart8");

// URL data JSON
fetch(apiUrl + "/surat/grafikBulan")
  .then((response) => response.json())
  .then((data) => {
    // Mengambil data dari kategori 1 dan kategori 2
    const kategori1 = data.find((item) => item.kategori === "8");
    // const kategori2 = data.find((item) => item.kategori === "4");

    // Menggabungkan data dari kategori 1 dan kategori 2
    const seriesData = [
      parseInt(kategori1.januari),
      parseInt(kategori1.februari),
      parseInt(kategori1.maret),
      parseInt(kategori1.april),
      parseInt(kategori1.mei),
      parseInt(kategori1.juni),
      parseInt(kategori1.juli),
      parseInt(kategori1.agustus),
      parseInt(kategori1.september),
      parseInt(kategori1.oktober),
      parseInt(kategori1.november),
      parseInt(kategori1.desember),
    ];

    var minichart4Colors = getChartColorsArray("#mini-chart8");
    var options = {
      series: [
        {
          data: seriesData,
        },
      ],
      chart: {
        type: "line",
        height: 50,
        sparkline: {
          enabled: true,
        },
      },
      colors: minichart4Colors,
      stroke: {
        curve: "smooth",
        width: 2,
      },
      tooltip: {
        fixed: {
          enabled: false,
        },
        x: {
          show: false,
        },
        y: {
          title: {
            formatter: function (seriesName) {
              return "";
            },
          },
          formatter: function (val) {
            return val.toFixed(0);
          },
        },
        marker: {
          show: false,
        },
      },
    };

    var chart = new ApexCharts(document.querySelector("#mini-chart8"), options);
    chart.render();
  })
  .catch((error) => {
    console.error("Error fetching data:", error);
  });
function fetchDataAndRenderChart2() {
  fetch(`${apiUrl}/surat/grafikTotal`) // Ganti 'your-endpoint' dengan endpoint yang sesuai
    .then((response) => response.json())
    .then((data) => {
      var piechartColors = getChartColorsArray("#wallet-balance");
      var options = {
        series: [
          parseInt(data.surat_masuk),
          parseInt(data.nota_dinas),
          parseInt(data.sk),
          parseInt(data.perbup),
          parseInt(data.proposal),
          parseInt(data.surat_undangan),
          parseInt(data.surat_keluar),
          parseInt(data.kerjasama),
        ],
        chart: {
          width: 227,
          height: 227,
          type: "pie",
        },
        labels: [
          "Surat Masuk",
          "Nota Dinas",
          "SK",
          "Perbup/Perda",
          "Proposal",
          "Surat Undangan",
          "Surat Keluar",
          "Kerjasama",
        ],
        colors: piechartColors,
        stroke: {
          width: 0,
        },
        legend: {
          show: false,
        },
        responsive: [
          {
            breakpoint: 480,
            options: {
              chart: {
                width: 200,
              },
            },
          },
        ],
      };

      var chart = new ApexCharts(
        document.querySelector("#wallet-balance"),
        options
      );
      chart.render();
    })
    .catch((error) => console.error("Error:", error));
}
document.addEventListener("DOMContentLoaded", fetchDataAndRenderChart2);
// var piechartColors = getChartColorsArray("#wallet-balance");
// var options = {
//   series: [35, 70],
//   chart: {
//     width: 227,
//     height: 227,
//     type: "pie",
//   },
//   labels: ["Ethereum", "Bitcoin"],
//   colors: piechartColors,
//   stroke: {
//     width: 0,
//   },
//   legend: {
//     show: false,
//   },
//   responsive: [
//     {
//       breakpoint: 480,
//       options: {
//         chart: {
//           width: 200,
//         },
//       },
//     },
//   ],
// };

// var chart = new ApexCharts(document.querySelector("#wallet-balance"), options);
// chart.render();

//
// Invested Overview
//
var radialchartColors = getChartColorsArray("#invested-overview");
// Fungsi untuk mengambil data dari URL
async function fetchData2() {
  const response = await fetch(apiUrl + "/surat/grafikVerif");
  const data = await response.json();
  return data;
}

// Fungsi untuk menghitung persentase
function calculatePercentage(diambil, total) {
  return (diambil / total) * 100;
}

// Fungsi utama
async function renderChart() {
  const data = await fetchData2();
  const percentage = calculatePercentage(
    parseInt(data.diambil),
    parseInt(data.total)
  );
  // // Mencetak persentase ke konsol
  // console.log("Persentase 'sudah':", percentage.toFixed(2) + "%");

  // // Anda juga bisa menampilkan persentase di halaman web jika diinginkan
  // document.getElementById(
  //   "percentage-display"
  // ).textContent = `Persentase 'sudah': ${percentage.toFixed(2)}%`;
  var radialchartColors = getChartColorsArray("#invested-overview");
  var options = {
    chart: {
      height: 270,
      type: "radialBar",
      offsetY: -10,
    },
    plotOptions: {
      radialBar: {
        startAngle: -130,
        endAngle: 130,
        dataLabels: {
          name: {
            show: false,
          },
          value: {
            offsetY: 10,
            fontSize: "18px",
            color: undefined,
            formatter: function (val) {
              return val.toFixed(2) + "%";
            },
          },
        },
      },
    },
    colors: [radialchartColors[0]],
    fill: {
      type: "gradient",
      gradient: {
        shade: "dark",
        type: "horizontal",
        gradientToColors: [radialchartColors[1]],
        shadeIntensity: 0.15,
        inverseColors: false,
        opacityFrom: 1,
        opacityTo: 1,
        stops: [20, 60],
      },
    },
    stroke: {
      dashArray: 4,
    },
    legend: {
      show: false,
    },
    series: [percentage],
    labels: ["Sudah"],
  };

  var chart = new ApexCharts(
    document.querySelector("#invested-overview"),
    options
  );

  chart.render();
}

// Panggil fungsi utama
renderChart();
// var radialchartColors = getChartColorsArray("#invested-overview");
// var options = {
//   chart: {
//     height: 270,
//     type: "radialBar",
//     offsetY: -10,
//   },
//   plotOptions: {
//     radialBar: {
//       startAngle: -130,
//       endAngle: 130,
//       dataLabels: {
//         name: {
//           show: false,
//         },
//         value: {
//           offsetY: 10,
//           fontSize: "18px",
//           color: undefined,
//           formatter: function (val) {
//             return val + "%";
//           },
//         },
//       },
//     },
//   },
//   colors: [radialchartColors[0]],
//   fill: {
//     type: "gradient",
//     gradient: {
//       shade: "dark",
//       type: "horizontal",
//       gradientToColors: [radialchartColors[1]],
//       shadeIntensity: 0.15,
//       inverseColors: false,
//       opacityFrom: 1,
//       opacityTo: 1,
//       stops: [20, 60],
//     },
//   },
//   stroke: {
//     dashArray: 4,
//   },
//   legend: {
//     show: false,
//   },
//   series: [90],
//   labels: ["Series A"],
// };

// var chart = new ApexCharts(
//   document.querySelector("#invested-overview"),
//   options
// );

// chart.render();

// Fungsi untuk mengambil data dari URL
async function fetchData(url) {
  const response = await fetch(url);
  return response.json();
}

// Fungsi untuk memformat data ke format yang dibutuhkan ApexCharts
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
  return data.map((item) => {
    let name;
    switch (item.kategori) {
      case "1":
        name = "Surat Masuk";
        break;
      case "2":
        name = "Nota Dinas";
        break;
      case "3":
        name = "SK";
        break;
      case "4":
        name = "Perbup/Perda";
        break;
      case "5":
        name = "Proposal";
        break;
      case "6":
        name = "Surat Undangan";
        break;
      case "7":
        name = "Surat Keluar";
        break;
      case "8":
        name = "Asman";
        break;
      default:
        name = "Unknown";
    }
    return {
      name: name,
      data: months.map((month) => parseInt(item[month])),
    };
  });
}

// Fungsi utama untuk membuat grafik
async function createChart() {
  try {
    const rawData = await fetchData(apiUrl + "/surat/grafikBulan");
    const formattedData = formatData(rawData);

    var barchartColors = getChartColorsArray("#market-overview");
    var options = {
      series: formattedData,
      chart: {
        type: "bar",
        height: 400,
        stacked: true,
        toolbar: {
          show: false,
        },
      },
      plotOptions: {
        bar: {
          columnWidth: "20%",
        },
      },
      colors: barchartColors,
      fill: {
        opacity: 1,
      },
      dataLabels: {
        enabled: false,
      },
      legend: {
        show: true,
      },
      yaxis: {
        labels: {
          formatter: function (y) {
            return y.toFixed(0);
          },
        },
      },
      xaxis: {
        categories: [
          "Jan",
          "Feb",
          "Mar",
          "Apr",
          "May",
          "Jun",
          "Jul",
          "Aug",
          "Sep",
          "Oct",
          "Nov",
          "Dec",
        ],
        labels: {
          rotate: -45,
        },
      },
    };

    var chart = new ApexCharts(
      document.querySelector("#market-overview"),
      options
    );
    chart.render();
  } catch (error) {
    console.error("Error fetching or processing data:", error);
  }
}

// Panggil fungsi untuk membuat grafik
createChart();

// MAp

var vectormapColors = getChartColorsArray("#sales-by-locations");
$("#sales-by-locations").vectorMap({
  map: "world_mill_en",
  normalizeFunction: "polynomial",
  hoverOpacity: 0.7,
  hoverColor: false,
  regionStyle: {
    initial: {
      fill: "#e9e9ef",
    },
  },
  markerStyle: {
    initial: {
      r: 9,
      fill: vectormapColors,
      "fill-opacity": 0.9,
      stroke: "#fff",
      "stroke-width": 7,
      "stroke-opacity": 0.4,
    },

    hover: {
      stroke: "#fff",
      "fill-opacity": 1,
      "stroke-width": 1.5,
    },
  },
  backgroundColor: "transparent",
  markers: [
    {
      latLng: [41.9, 12.45],
      name: "USA",
    },
    {
      latLng: [12.05, -61.75],
      name: "Russia",
    },
    {
      latLng: [1.3, 103.8],
      name: "Australia",
    },
  ],
});
