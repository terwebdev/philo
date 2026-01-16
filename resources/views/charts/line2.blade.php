<!-- Line Chart -->
<div id="reportsLine2"></div>

<script>

document.addEventListener("DOMContentLoaded", () => {

    var options = {
        series: [
        {
            name: "2025",
            data: [
                79.47,
                76.97,
                78.51,
                72.85,
                73.41,
                74.16
            ]
        },
        ],
        chart: {
            height: 350,
            width: '100%',
            type: 'line',
            dropShadow: {
                enabled: true,
                color: '#000',
                top: 18,
                left: 7,
                blur: 10,
                opacity: 0.5
            },
            zoom: {
                enabled: false
            },
            toolbar: {
                show: false
            },
            padding: {
                top: 20,    // Top padding
                right: 30,  // Right padding
                bottom: 20, // Bottom padding
                left: 30    // Left padding
            }
        },
        annotations: {
            yaxis: [{
                y: 74.16, // Value of the last point
                label: {
                    text: '74.16%', // Label text (last value)
                    style: {
                        color: '#E51E28',
                        fontSize: '20px', // Bigger font size for the last value
                        fontWeight: 'bold'
                    },
                    offsetY: -25,
                    offsetX: 4,
                    background: {
                        enabled: false,
                    }
                }
            }]
        },
        stroke: {
            width: 3,        // Line thickness
            curve: 'smooth', // Line style (smooth or straight)
            dashArray: [5, 5] // Dashed line pattern ([dash length, gap length])
        },
        grid: {
            borderColor: '#e7e7e7',
            row: {
                colors: ['#f3f3f3', 'transparent'], // takes an array which will be repeated on columns
                opacity: 0.5
            },
        },
        markers: {
            size: 7, // Circle size
            shape: 'circle', // Circle marker
        },
        colors: ['#E51E28', '#E51E28'],
        xaxis: {
            categories: [
                2562,
                2563,
                2564,
                2565,
                2566,
                2567
            ],
            labels: {
                style: {
                    fontSize: '14px', // Set font size here
                    fontFamily: 'Noto Serif Thai', // Optionally set the font family
                    colors: '#000' // Optionally set label colors
                }
            }
            
            // rotate: 10, // Angle of rotation for labels
        },
        yaxis: {
            // title: {
            //     text: 'Customers experience'
            // },
            min: 60,
            max: 100,
            show: false,
        },
        dataLabels: {
            enabled: true,
            formatter: function (val) {
                if (val == 74.16) {
                    return '';
                }
                // return value;
                return val.toFixed(2) + '%';
            },
            useHtml:true,
            offsetY: -25, // Position the label above the data point
            offsetX: 6, // Position the label above the data point
            style: {
                colors: ['#333'], // Optional: Customize the color of the labels
                fontSize: '14px',
                fontWeight: 'bold',
            },
            background: {
                enabled: false,
            }
        },
    };

    var chart = new ApexCharts(document.querySelector("#reportsLine2"), options);
    chart.render();

    
});
</script>
<!-- End Line Chart -->