<!-- Line Chart -->
<div id="reportCol7"></div>

<script>

document.addEventListener("DOMContentLoaded", () => {
    var options = {
            series: [{
                data: [
                    80.30,
                    79.75,
                    91.04,
                    77.27,
                    90.92,
                    70.55,
                    81.11,
                    74.10,
                    77.16,
                    79.77,
                    74.71,
                    78.89,
                    82.29,
                    90.28,
                    72.14,
                    77.44,
                    81.04,
                    81.07,
                    75.71,
                    88.98,
                    75.42,
                    80.93,
                    88.08,
                    91.46,
                    85.56,
                    78.12,
                    87.16,
                    76.06,
                    94.44,
                    87.55,
                    76.32,
                    83.17,

                ]
            }],
            legend: {
                show: false // Hides the legend
            },
            chart: {
                type: 'bar',
                height: 800
            },
            plotOptions: {
                bar: {
                barHeight: '100%',
                distributed: true,
                horizontal: true,
                dataLabels: {
                    position: 'bottom'
                },
                }
            },
            colors: [
                '#0a5cbb','#4D93D6','#4D93D6','#4D93D6','#4D93D6','#4D93D6','#4D93D6','#4D93D6','#4D93D6','#4D93D6','#4D93D6','#4D93D6','#4D93D6'
                ,'#4D93D6','#4D93D6','#4D93D6','#4D93D6','#4D93D6','#4D93D6','#4D93D6','#4D93D6','#4D93D6','#4D93D6','#4D93D6','#4D93D6','#4D93D6'
                ,'#4D93D6','#4D93D6','#4D93D6','#4D93D6','#4D93D6','#4D93D6'
            ],
            dataLabels: {
                enabled: true,
                textAnchor: 'start',
                style: {
                    fontSize: '14px',
                    fontFamily: 'Noto Serif Thai', // Set your desired font family
                    fontWeight: 'bold',
                    colors: ['#fff','#fff','#00ad2f']
                },
                formatter: function (val, opt) {
                    return opt.w.globals.labels[opt.dataPointIndex] + ":  " + val + "%"
                },
                offsetX: 0,
                dropShadow: {
                    enabled: true
                }
            },
            stroke: {
                width: 1,
                colors: ['#fff']
            },
            xaxis: {
                categories: [
                    'ภาพรวม',
                    'ฝ่ายกลุ่มอุตสาหกรรม 1',
                    'ฝ่ายกลุ่มอุตสาหกรรม 2',
                    'ฝ่ายกลุ่มอุตสาหกรรม 3',
                    'ฝ่ายกลุ่มอุตสาหกรรม 4',
                    'ฝ่ายการตลาดวิสาหกิจขนาดกลางและขนาดย่อม',
                    'ฝ่ายกิจการสาขา',
                    'ศูนย์ความเป็นเลิศด้านการค้า',
                    'ฝ่ายพันธมิตรและสำนักงานผู้แทน',
                    'ฝ่ายวิเคราะห์และปฏิบัติการรับประกัน',
                    'ฝ่ายส่งเสริมการรับประกันการส่งออกและการลงทุน',
                    'ฝ่ายกลยุทธ์องค์กร',
                    'ฝ่ายพัฒนากระบวนการและนวัตกรรม',
                    'ฝ่ายพัฒนาผลิตภัณฑ์',
                    'ฝ่ายวิจัยธุรกิจ',
                    'ฝ่ายกฎหมายและนิติกรรม',
                    'ฝ่ายธุรกิจธนาคาร',
                    'ฝ่ายบริหารหนี้',
                    'ฝ่ายวิเคราะห์สินเชื่อขนาดใหญ่',
                    'ฝ่ายวิเคราะห์สินเชื่อขนาดกลางและขนาดย่อม',
                    'ฝ่ายบริหารและพัฒนาเทคโนโลยีสารสนเทศ',
                    'ฝ่ายปฏิบัติการเทคโนโลยีสารสนเทศ',
                    'ฝ่ายธุรการ',
                    'ฝ่ายบริหารเงิน',
                    'ฝ่ายบัญชี',
                    'ฝ่ายกำกับการปฏิบัติงาน',
                    'ฝ่ายบริหารความเสี่ยง',
                    'สำนักกรรมการผู้จัดการ',
                    'ฝ่ายตรวจสอบ',
                    'ฝ่ายทรัพยากรบุคคล',
                    'ฝ่ายส่งเสริมภาพลักษณ์และสื่อสารองค์กร',
                    'รายงานตรงต่อกรรมการผู้จัดการ',

                ],
            },
            yaxis: {
                labels: {
                    show: false
                }
            },
            // title: {
            //     text: 'Custom DataLabels',
            //     align: 'center',
            //     floating: true
            // },
            // subtitle: {
            //     text: 'Category Names as DataLabels inside bars',
            //     align: 'center',
            // },
            tooltip: {
                theme: 'dark',
                x: {
                    show: true
                },
                y: {
                title: {
                    formatter: function () {
                    return ''
                    }
                }
                }
            }
        };

        var chart = new ApexCharts(document.querySelector("#reportCol7"), options);
        chart.render()

});
</script>