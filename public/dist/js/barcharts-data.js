"use strict";

var eChartInstance = null; // ✅ simpan instance global

var echartsConfig = function (ruasId = 0) {
  if ($("#e_chart_1").length > 0) {
    $.ajax({
      url: `/beranda/chart-data/${ruasId}`,
      method: "GET",
      dataType: "json",
      success: function (res) {
        // Ambil hanya tanggal dari format YYYY-MM-DD
        var labelDates = res.labels.map(function (d) {
          var date = new Date(d);
          return date.getDate(); // hanya angka tanggal (1–31)
        });

        var values = (res.values || []).map(function (v) {
          return parseInt(v, 10) || 0;
        });

        var filesizes = (res.filesizes || []).map(function (v) {
          return parseInt(v, 10) || 0;
        });

        // Hitung nilai maksimum untuk yAxis
        var maxVal = values.length ? Math.max(...values) : 0;
        if (maxVal <= 0) maxVal = 1;

        var segments = 5;
        var interval = Math.ceil(maxVal / segments);
        if (interval <= 0) interval = 1;

        // Init chart sekali aja
        if (!eChartInstance) {
          eChartInstance = echarts.init(document.getElementById("e_chart_1"));
        }

        function formatBytes(bytes) {
          if (bytes === 0) return "0 B";
          var k = 1024;
          var sizes = ["B", "KB", "MB", "GB"];
          var i = Math.floor(Math.log(bytes) / Math.log(k));
          return (
            parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + " " + sizes[i]
          );
        }

        var option = {
          color: ["#3a55b1"],
          tooltip: {
            show: true,
            trigger: "axis",
            backgroundColor: "#fff",
            borderRadius: 6,
            padding: 6,
            axisPointer: { lineStyle: { width: 0 } },
            textStyle: {
              color: "#324148",
              fontFamily: '"Nunito", sans-serif',
              fontSize: 12,
            },
            formatter: function (params) {
              var p = params[0];
              var idx = p.dataIndex;
              var fullDate = res.labels[idx] || "";
              var size = filesizes[idx] || 0;

              return (
                (fullDate ? fullDate + "<br/>" : "") +
                "Upload: " +
                p.value +
                "<br/>" +
                "Size: " +
                formatBytes(size)
              );
            },
          },

          xAxis: [
            {
              type: "category",
              data: labelDates,
              axisLine: { show: true },
              axisTick: { show: true },
              axisLabel: { color: "#5e7d8a", fontSize: 11 },
            },
          ],

          yAxis: {
            type: "value",
            min: 0,
            max: maxVal,
            interval: interval,
            axisLine: { show: true },
            axisTick: { show: true },
            axisLabel: {
              color: "#5e7d8a",
              formatter: function (value) {
                return Math.round(value);
              },
            },
            splitLine: { lineStyle: { color: "transparent" } },
          },

          grid: {
            top: "3%",
            left: "3%",
            right: "3%",
            bottom: "3%",
            containLabel: true,
          },

          series: [
            {
              data: values,
              type: "bar",
              barMaxWidth: 10,
              itemStyle: { normal: { barBorderRadius: [6, 6, 0, 0] } },
              animationDuration: 600, // ✅ animasi saat ganti data
            },
          ],
        };

        // Update data (tanpa destroy)
        eChartInstance.setOption(option, true);

        // Resize agar selalu pas
        setTimeout(() => eChartInstance.resize(), 50);
      },
      error: function (xhr, status, error) {
        console.error("Chart data load error:", error);
      },
    });
  }
};

// Resize event (BENAR)
$(window).on("resize", function () {
  if (eChartInstance) {
    eChartInstance.resize();
  }
});
