<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>第一个 Highcharts 图表</title>
</head>
<body>
<!-- 图表容器 DOM -->
<div id="container" style="width: 100%;height:400px;"></div>
<!-- 引入 highcharts.js -->
<script src="http://cdn.highcharts.com.cn/highcharts/highcharts.js"></script>
<script src="https://cdn.bootcdn.net/ajax/libs/jquery/3.6.0/jquery.js"></script>
<script>
    $.get("getBtcAnlysis", function (ret) {
        console.log(ret.data);
        console.log(ret.data.date_list);
        console.log(ret.data.price_list);
        console.log(ret.data.avg_highest_price_list);
        console.log(ret.data.avg_highest_ratio_list);
        var chart = Highcharts.chart('container', {
            chart: {
                type: 'line'
            },
            title: {
                text: ret.data.title+'分析'
            },
            subtitle: {
                text: ''
            },
            xAxis: {
                categories: ret.data.date_list
            },
            yAxis: [
                { // Primary yAxis
                    labels: {
                        style: {
                            color: Highcharts.getOptions().colors[1]
                        }
                    },
                    title: {
                        text: '价格',
                        style: {
                            color: Highcharts.getOptions().colors[1]
                        }
                    }
                }, { // Secondary yAxis
                    title: {
                        text: '环比',
                        style: {
                            color: Highcharts.getOptions().colors[0]
                        }
                    },
                    labels: {
                        style: {
                            color: Highcharts.getOptions().colors[0]
                        }
                    },
                    opposite: true
                }
            ],
            plotOptions: {
                series: {
                    cursor: 'pointer',
                    marker: {
                        lineWidth: 1
                    }
                }
            },
            series: [
                {
                    name: '价格',
                    data: ret.data.price_list
                }
                ,
                {
                    name: '均高',
                    data: ret.data.avg_highest_price_list
                },
                {
                    name: '均低',
                    data: ret.data.avg_lowest_price_list
                }
                , {
                    name: '均低环比',
                    yAxis: 1,
                    data: ret.data.avg_lowest_ratio_list
                }
                , {
                    name: '均高环比',
                    yAxis: 1,
                    data: ret.data.avg_highest_ratio_list
                }
            ]
        });
    });
</script>
</body>
</html>
