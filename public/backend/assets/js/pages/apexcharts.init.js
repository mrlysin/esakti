/*
Template Name: Minia - Admin & Dashboard Template
Author: Themesbrand
Website: https://themesbrand.com/
Contact: themesbrand@gmail.com
File: Apex Chart init js
*/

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

//  line chart datalabel
// var lineDatalabelColors = getChartColorsArray("#line_chart_datalabel");
// var options = {
//   chart: {
//     height: 380,
//     type: "line",
//     zoom: {
//       enabled: false,
//     },
//     toolbar: {
//       show: false,
//     },
//   },
//   colors: lineDatalabelColors,
//   dataLabels: {
//     enabled: false,
//   },
//   stroke: {
//     width: [3, 3],
//     curve: "straight",
//   },
//   series: [
//     {
//       name: "Masuk - 2024",
//       data: [26, 24, 32, 36, 33, 31, 33, 30, 29, 34, 34, 36],
//     },
//     {
//       name: "Keluar - 2024",
//       data: [14, 11, 16, 12, 17, 13, 12, 14, 16, 16, 14, 13],
//     },
//   ],
//   title: {
//     text: "Surat Masuk dan Surat Keluar",
//     align: "left",
//     style: {
//       fontWeight: "500",
//     },
//   },
//   grid: {
//     row: {
//       colors: ["transparent", "transparent"], // takes an array which will be repeated on columns
//       opacity: 0.2,
//     },
//     borderColor: "#f1f1f1",
//   },
//   markers: {
//     style: "inverted",
//     size: 0,
//   },
//   xaxis: {
//     categories: [
//       "Jan",
//       "Feb",
//       "Mar",
//       "Apr",
//       "May",
//       "Jun",
//       "Jul",
//       "Aug",
//       "Sep",
//       "Oct",
//       "Nov",
//       "Dec",
//     ],
//     title: {
//       text: "Bulan",
//     },
//   },
//   yaxis: {
//     title: {
//       text: "Jumlah",
//     },
//     min: 5,
//     max: 40,
//   },
//   legend: {
//     position: "top",
//     horizontalAlign: "right",
//     floating: true,
//     offsetY: -25,
//     offsetX: -5,
//   },
//   responsive: [
//     {
//       breakpoint: 600,
//       options: {
//         chart: {
//           toolbar: {
//             show: false,
//           },
//         },
//         legend: {
//           show: false,
//         },
//       },
//     },
//   ],
// };

// var chart = new ApexCharts(
//   document.querySelector("#line_chart_datalabel"),
//   options
// );

// chart.render();

// async function fetchDataAndRenderChart() {
//   try {
//     console.log("Fetching data from API...");
//     const response = await fetch("https://srikandi.me/surat/grafikBulan");
//     if (!response.ok) {
//       throw new Error("Network response was not ok");
//     }

//     const data = await response.json();
//     console.log("Data fetched:", data);

//     // Extract series data from JSON
//     const masukData = data.find((item) => item.kategori === "1");
//     const keluarData = data.find((item) => item.kategori === "2");

//     if (!masukData || !keluarData) {
//       throw new Error("Data format is incorrect");
//     }

//     console.log("Masuk Data:", masukData);
//     console.log("Keluar Data:", keluarData);

//     const series = [
//       {
//         name: "Masuk - 2024",
//         data: [
//           parseInt(masukData.januari),
//           parseInt(masukData.februari),
//           parseInt(masukData.maret),
//           parseInt(masukData.april),
//           parseInt(masukData.mei),
//           parseInt(masukData.juni),
//           parseInt(masukData.juli),
//           parseInt(masukData.agustus),
//           parseInt(masukData.september),
//           parseInt(masukData.oktober),
//           parseInt(masukData.november),
//           parseInt(masukData.desember),
//         ],
//       },
//       {
//         name: "Keluar - 2024",
//         data: [
//           parseInt(keluarData.januari),
//           parseInt(keluarData.februari),
//           parseInt(keluarData.maret),
//           parseInt(keluarData.april),
//           parseInt(keluarData.mei),
//           parseInt(keluarData.juni),
//           parseInt(keluarData.juli),
//           parseInt(keluarData.agustus),
//           parseInt(keluarData.september),
//           parseInt(keluarData.oktober),
//           parseInt(keluarData.november),
//           parseInt(keluarData.desember),
//         ],
//       },
//     ];

//     console.log("Series Data:", series);

//     // Configuration for the chart
//     var options = {
//       chart: {
//         height: 380,
//         type: "line",
//         zoom: {
//           enabled: false,
//         },
//         toolbar: {
//           show: false,
//         },
//       },
//       colors: columnDatalabelColors,
//       dataLabels: {
//         enabled: false,
//       },
//       stroke: {
//         width: [3, 3],
//         curve: "straight",
//       },
//       series: series,
//       title: {
//         text: "Surat Masuk dan Surat Keluar",
//         align: "left",
//         style: {
//           fontWeight: "500",
//         },
//       },
//       grid: {
//         row: {
//           colors: ["transparent", "transparent"], // takes an array which will be repeated on columns
//           opacity: 0.2,
//         },
//         borderColor: "#f1f1f1",
//       },
//       markers: {
//         style: "inverted",
//         size: 0,
//       },
//       xaxis: {
//         categories: [
//           "Jan",
//           "Feb",
//           "Mar",
//           "Apr",
//           "May",
//           "Jun",
//           "Jul",
//           "Aug",
//           "Sep",
//           "Oct",
//           "Nov",
//           "Dec",
//         ],
//         title: {
//           text: "Bulan",
//         },
//       },
//       yaxis: {
//         title: {
//           text: "Jumlah",
//         },
//         min: 0,
//         max: 10,
//       },
//       legend: {
//         position: "top",
//         horizontalAlign: "right",
//         floating: true,
//         offsetY: -25,
//         offsetX: -5,
//       },
//       responsive: [
//         {
//           breakpoint: 600,
//           options: {
//             chart: {
//               toolbar: {
//                 show: false,
//               },
//             },
//             legend: {
//               show: false,
//             },
//           },
//         },
//       ],
//     };

//     var chart = new ApexCharts(
//       document.querySelector("#line_chart_datalabel"),
//       options
//     );

//     console.log("Rendering chart...");
//     chart.render();
//     console.log("Chart rendered successfully");
//   } catch (error) {
//     console.error("Error fetching or processing data:", error);
//   }
// }
// fetchDataAndRenderChart();

document.addEventListener("DOMContentLoaded", () => {
  fetchYearsAndRenderChart(); // Load years and chart for the default year on page load
});

async function fetchYearsAndRenderChart() {
  try {
    // Fetch available years
    const yearsResponse = await fetch("https://srikandi.me/surat/tahun");
    if (!yearsResponse.ok) {
      throw new Error("Network response was not ok");
    }

    const yearsResult = await yearsResponse.json();
    if (yearsResult.status !== 200) {
      throw new Error("Failed to fetch years");
    }

    const yearSelect = document.getElementById("tahun");
    yearsResult.data.forEach((item) => {
      const option = document.createElement("option");
      option.value = item.tahun;
      option.text = item.tahun;
      yearSelect.appendChild(option);
    });

    // Set default year to the current year
    const currentYear = new Date().getFullYear();
    yearSelect.value = currentYear;

    // Fetch and render chart data for the default year
    await fetchDataAndRenderChart(currentYear);
  } catch (error) {
    console.error("Error fetching years or rendering chart:", error);
  }
}

let columnDatalabelChart; // Variable to hold the chart instance

async function fetchDataAndRenderChart(year) {
  try {
    console.log("Fetching data from API...");
    const response = await fetch(
      `https://srikandi.me/surat/grafikBulan?tahun=${year}`
    );
    if (!response.ok) {
      throw new Error("Network response was not ok");
    }

    const data = await response.json();
    console.log("Data fetched:", data);

    const masukData = data.find((item) => item.kategori === "1");
    const keluarData = data.find((item) => item.kategori === "2");

    if (!masukData || !keluarData) {
      throw new Error("Data format is incorrect");
    }

    console.log("Masuk Data:", masukData);
    console.log("Keluar Data:", keluarData);

    const series = [
      {
        name: `Masuk - ${year}`,
        data: [
          parseInt(masukData.januari),
          parseInt(masukData.februari),
          parseInt(masukData.maret),
          parseInt(masukData.april),
          parseInt(masukData.mei),
          parseInt(masukData.juni),
          parseInt(masukData.juli),
          parseInt(masukData.agustus),
          parseInt(masukData.september),
          parseInt(masukData.oktober),
          parseInt(masukData.november),
          parseInt(masukData.desember),
        ],
      },
      {
        name: `Keluar - ${year}`,
        data: [
          parseInt(keluarData.januari),
          parseInt(keluarData.februari),
          parseInt(keluarData.maret),
          parseInt(keluarData.april),
          parseInt(keluarData.mei),
          parseInt(keluarData.juni),
          parseInt(keluarData.juli),
          parseInt(keluarData.agustus),
          parseInt(keluarData.september),
          parseInt(keluarData.oktober),
          parseInt(keluarData.november),
          parseInt(keluarData.desember),
        ],
      },
    ];

    console.log("Series Data:", series);

    const options = {
      chart: {
        height: 380,
        type: "line",
        zoom: {
          enabled: false,
        },
        toolbar: {
          show: false,
        },
      },
      colors: JSON.parse(
        document.getElementById("line_chart_datalabel").dataset.colors
      ),
      dataLabels: {
        enabled: false,
      },
      stroke: {
        width: [3, 3],
        curve: "straight",
      },
      series: series,
      title: {
        text: `Surat Masuk dan Surat Keluar - ${year}`,
        align: "left",
        style: {
          fontWeight: "500",
        },
      },
      grid: {
        row: {
          colors: ["transparent", "transparent"],
          opacity: 0.2,
        },
        borderColor: "#f1f1f1",
      },
      markers: {
        style: "inverted",
        size: 0,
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
        title: {
          text: "Bulan",
        },
      },
      yaxis: {
        title: {
          text: "Jumlah",
        },
        min: 0,
        max: 10,
      },
      legend: {
        position: "top",
        horizontalAlign: "right",
        floating: true,
        offsetY: -25,
        offsetX: -5,
      },
      responsive: [
        {
          breakpoint: 600,
          options: {
            chart: {
              toolbar: {
                show: false,
              },
            },
            legend: {
              show: false,
            },
          },
        },
      ],
    };

    if (chart) {
      chart.destroy(); // Destroy the previous chart instance
    }

    chart = new ApexCharts(
      document.querySelector("#line_chart_datalabel"),
      options
    );

    console.log("Rendering chart...");
    chart.render();
    console.log("Chart rendered successfully");
  } catch (error) {
    console.error("Error fetching or processing data:", error);
  }
}

function handleSubmit(event) {
  event.preventDefault(); // Prevent default form submission
  const year = document.getElementById("tahun").value;
  fetchDataAndRenderChart(year);
}

function resetForm() {
  const yearSelect = document.getElementById("tahun");
  const currentYear = new Date().getFullYear();
  yearSelect.value = currentYear;
  fetchDataAndRenderChart(currentYear);
}

//  line chart datalabel
var lineDashedColors = getChartColorsArray("#line_chart_dashed");
var options = {
  chart: {
    height: 380,
    type: "line",
    zoom: {
      enabled: false,
    },
    toolbar: {
      show: false,
    },
  },
  colors: lineDashedColors,
  dataLabels: {
    enabled: false,
  },
  stroke: {
    width: [3, 4, 3],
    curve: "straight",
    dashArray: [0, 8, 5],
  },
  series: [
    {
      name: "Session Duration",
      data: [45, 52, 38, 24, 33, 26, 21, 20, 6, 8, 15, 10],
    },
    {
      name: "Page Views",
      data: [36, 42, 60, 42, 13, 18, 29, 37, 36, 51, 32, 35],
    },
    {
      name: "Total Visits",
      data: [89, 56, 74, 98, 72, 38, 64, 46, 84, 58, 46, 49],
    },
  ],
  title: {
    text: "Page Statistics",
    align: "left",
    style: {
      fontWeight: "500",
    },
  },
  markers: {
    size: 0,

    hover: {
      sizeOffset: 6,
    },
  },
  xaxis: {
    categories: [
      "01 Jan",
      "02 Jan",
      "03 Jan",
      "04 Jan",
      "05 Jan",
      "06 Jan",
      "07 Jan",
      "08 Jan",
      "09 Jan",
      "10 Jan",
      "11 Jan",
      "12 Jan",
    ],
  },
  tooltip: {
    y: [
      {
        title: {
          formatter: function (val) {
            return val + " (mins)";
          },
        },
      },
      {
        title: {
          formatter: function (val) {
            return val + " per session";
          },
        },
      },
      {
        title: {
          formatter: function (val) {
            return val;
          },
        },
      },
    ],
  },
  grid: {
    borderColor: "#f1f1f1",
  },
};

var chart = new ApexCharts(
  document.querySelector("#line_chart_dashed"),
  options
);

chart.render();

//   spline_area
var splneAreaColors = getChartColorsArray("#spline_area");
var options = {
  chart: {
    height: 350,
    type: "area",
    toolbar: {
      show: false,
    },
  },
  dataLabels: {
    enabled: false,
  },
  stroke: {
    curve: "smooth",
    width: 3,
  },
  series: [
    {
      name: "series1",
      data: [34, 40, 28, 52, 42, 109, 100],
    },
    {
      name: "series2",
      data: [32, 60, 34, 46, 34, 52, 41],
    },
  ],
  colors: splneAreaColors,
  xaxis: {
    type: "datetime",
    categories: [
      "2018-09-19T00:00:00",
      "2018-09-19T01:30:00",
      "2018-09-19T02:30:00",
      "2018-09-19T03:30:00",
      "2018-09-19T04:30:00",
      "2018-09-19T05:30:00",
      "2018-09-19T06:30:00",
    ],
  },
  grid: {
    borderColor: "#f1f1f1",
  },
  tooltip: {
    x: {
      format: "dd/MM/yy HH:mm",
    },
  },
};

var chart = new ApexCharts(document.querySelector("#spline_area"), options);

chart.render();

// column chart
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
  series: [
    {
      name: "Net Profit",
      data: [46, 57, 59, 54, 62, 58, 64, 60, 66],
    },
    {
      name: "Revenue",
      data: [74, 83, 102, 97, 86, 106, 93, 114, 94],
    },
    {
      name: "Free Cash Flow",
      data: [37, 42, 38, 26, 47, 50, 54, 55, 43],
    },
  ],
  colors: columnColors,
  xaxis: {
    categories: ["Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct"],
  },
  yaxis: {
    title: {
      text: "$ (thousands)",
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
        return "$ " + val + " thousands";
      },
    },
  },
};

var chart = new ApexCharts(document.querySelector("#column_chart"), options);

chart.render();

// column chart with datalabels
var columnDatalabelColors = getChartColorsArray("#column_chart_datalabel");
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
      borderRadius: 10,
      dataLabels: {
        position: "top", // top, center, bottom
      },
    },
  },
  dataLabels: {
    enabled: true,
    formatter: function (val) {
      return val + "%";
    },
    offsetY: -22,
    style: {
      fontSize: "12px",
      colors: ["#304758"],
    },
  },
  series: [
    {
      name: "Inflation",
      data: [2.5, 3.2, 5.0, 10.1, 4.2, 3.8, 3, 2.4, 4.0, 1.2, 3.5, 0.8],
    },
  ],
  colors: columnDatalabelColors,
  grid: {
    borderColor: "#f1f1f1",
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
    position: "top",
    labels: {
      offsetY: -18,
    },
    axisBorder: {
      show: false,
    },
    axisTicks: {
      show: false,
    },
    crosshairs: {
      fill: {
        type: "gradient",
        gradient: {
          colorFrom: "#D8E3F0",
          colorTo: "#BED1E6",
          stops: [0, 100],
          opacityFrom: 0.4,
          opacityTo: 0.5,
        },
      },
    },
    tooltip: {
      enabled: true,
      offsetY: -35,
    },
  },

  yaxis: {
    axisBorder: {
      show: false,
    },
    axisTicks: {
      show: false,
    },
    labels: {
      show: false,
      formatter: function (val) {
        return val + "%";
      },
    },
  },
  title: {
    text: "Monthly Inflation in Argentina, 2002",
    floating: true,
    offsetY: 330,
    align: "center",
    style: {
      color: "#444",
      fontWeight: "500",
    },
  },
};

var chart = new ApexCharts(
  document.querySelector("#column_chart_datalabel"),
  options
);

chart.render();

// Bar chart
var barColors = getChartColorsArray("#bar_chart");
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
      horizontal: true,
    },
  },
  dataLabels: {
    enabled: false,
  },
  series: [
    {
      data: [380, 430, 450, 475, 550, 584, 780, 1100, 1220, 1365],
    },
  ],
  colors: barColors,
  grid: {
    borderColor: "#f1f1f1",
  },
  xaxis: {
    categories: [
      "South Korea",
      "Canada",
      "United Kingdom",
      "Netherlands",
      "Italy",
      "France",
      "Japan",
      "United States",
      "China",
      "Germany",
    ],
  },
};

var chart = new ApexCharts(document.querySelector("#bar_chart"), options);

chart.render();

// Mixed chart
var mixedColors = getChartColorsArray("#mixed_chart");
var options = {
  chart: {
    height: 350,
    type: "line",
    stacked: false,
    toolbar: {
      show: false,
    },
  },
  stroke: {
    width: [0, 2, 4],
    curve: "smooth",
  },
  plotOptions: {
    bar: {
      columnWidth: "50%",
    },
  },
  colors: mixedColors,
  series: [
    {
      name: "Team A",
      type: "column",
      data: [23, 11, 22, 27, 13, 22, 37, 21, 44, 22, 30],
    },
    {
      name: "Team B",
      type: "area",
      data: [44, 55, 41, 67, 22, 43, 21, 41, 56, 27, 43],
    },
    {
      name: "Team C",
      type: "line",
      data: [30, 25, 36, 30, 45, 35, 64, 52, 59, 36, 39],
    },
  ],
  fill: {
    opacity: [0.85, 0.25, 1],
    gradient: {
      inverseColors: false,
      shade: "light",
      type: "vertical",
      opacityFrom: 0.85,
      opacityTo: 0.55,
      stops: [0, 100, 100, 100],
    },
  },
  labels: [
    "01/01/2003",
    "02/01/2003",
    "03/01/2003",
    "04/01/2003",
    "05/01/2003",
    "06/01/2003",
    "07/01/2003",
    "08/01/2003",
    "09/01/2003",
    "10/01/2003",
    "11/01/2003",
  ],
  markers: {
    size: 0,
  },
  xaxis: {
    type: "datetime",
  },
  yaxis: {
    title: {
      text: "Points",
    },
  },
  tooltip: {
    shared: true,
    intersect: false,
    y: {
      formatter: function (y) {
        if (typeof y !== "undefined") {
          return y.toFixed(0) + " points";
        }
        return y;
      },
    },
  },
  grid: {
    borderColor: "#f1f1f1",
  },
};

var chart = new ApexCharts(document.querySelector("#mixed_chart"), options);

chart.render();

//  Radial chart
var radialColors = getChartColorsArray("#radial_chart");
var options = {
  chart: {
    height: 370,
    type: "radialBar",
  },
  plotOptions: {
    radialBar: {
      dataLabels: {
        name: {
          fontSize: "22px",
        },
        value: {
          fontSize: "16px",
        },
        total: {
          show: true,
          label: "Total",
          formatter: function (w) {
            // By default this function returns the average of all series. The below is just an example to show the use of custom formatter function
            return 249;
          },
        },
        dropShadow: {
          enabled: false,
        },
      },
    },
  },
  series: [44, 55, 67, 83],
  labels: ["Computer", "Tablet", "Laptop", "Mobile"],
  colors: radialColors,
};

var chart = new ApexCharts(document.querySelector("#radial_chart"), options);

chart.render();

// pie chart
var pieColors = getChartColorsArray("#pie_chart");
var options = {
  chart: {
    height: 320,
    type: "pie",
  },
  series: [44, 55, 41, 17, 15],
  labels: ["Series 1", "Series 2", "Series 3", "Series 4", "Series 5"],
  colors: pieColors,
  legend: {
    show: true,
    position: "bottom",
    horizontalAlign: "center",
    verticalAlign: "middle",
    floating: false,
    fontSize: "14px",
    offsetX: 0,
  },
  responsive: [
    {
      breakpoint: 600,
      options: {
        chart: {
          height: 240,
        },
        legend: {
          show: false,
        },
      },
    },
  ],
};

var chart = new ApexCharts(document.querySelector("#pie_chart"), options);

chart.render();

// Donut chart
var donutColors = getChartColorsArray("#donut_chart");
var options = {
  chart: {
    height: 320,
    type: "donut",
  },
  series: [44, 55, 41, 17, 15],
  labels: ["Series 1", "Series 2", "Series 3", "Series 4", "Series 5"],
  colors: donutColors,
  legend: {
    show: true,
    position: "bottom",
    horizontalAlign: "center",
    verticalAlign: "middle",
    floating: false,
    fontSize: "14px",
    offsetX: 0,
  },
  responsive: [
    {
      breakpoint: 600,
      options: {
        chart: {
          height: 240,
        },
        legend: {
          show: false,
        },
      },
    },
  ],
};

var chart = new ApexCharts(document.querySelector("#donut_chart"), options);

chart.render();
