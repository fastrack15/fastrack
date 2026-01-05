/*Dashboard3 Init*/

"use strict";

/*****E-Charts function start*****/
var echartsConfig = function () {
  if ($("#e_chart_1").length > 0) {
    var eChart_1 = echarts.init(document.getElementById("e_chart_1"));
    var option = {
      color: ["#3a55b1"],
      tooltip: {
        show: true,
        trigger: "axis",
        backgroundColor: "#fff",
        borderRadius: 6,
        padding: 6,
        axisPointer: {
          lineStyle: {
            width: 0,
          },
        },
        textStyle: {
          color: "#324148",
          fontFamily: '"Nunito", sans-serif',
          fontSize: 12,
        },
      },

      xAxis: [
        {
          type: "category",
          data: ["Mon", "Tue", "Wed", "Thu", "Fri", "Sat", "Sun"],
          axisLine: {
            show: false,
          },
          axisTick: {
            show: false,
          },
          axisLabel: {
            textStyle: {
              color: "#5e7d8a",
            },
          },
        },
      ],
      yAxis: {
        type: "value",
        axisLine: {
          show: false,
        },
        axisTick: {
          show: false,
        },
        axisLabel: {
          textStyle: {
            color: "#5e7d8a",
          },
        },
        splitLine: {
          lineStyle: {
            color: "transparent",
          },
        },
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
          data: [120, 200, 150, 80, 70, 110, 130],
          type: "bar",
          barMaxWidth: 30,
          itemStyle: {
            normal: {
              barBorderRadius: [6, 6, 0, 0],
            },
          },
        },
      ],
    };
    eChart_1.setOption(option);
    eChart_1.resize();
  }
};
/*****E-Charts function end*****/

/*****Resize function start*****/
var echartResize;
$(window)
  .on("resize", function () {
    /*E-Chart Resize*/
    clearTimeout(echartResize);
    echartResize = setTimeout(echartsConfig, 100);
  })
  .resize();
/*****Resize function end*****/

/*****Function Call start*****/
echartsConfig();
/*****Function Call end*****/
