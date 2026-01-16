    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
      google.charts.load("current", {packages:["corechart"]});
      google.charts.setOnLoadCallback(drawChart);

      function drawChart() {
        var data = google.visualization.arrayToDataTable([
          ['ปี', 'ร้อยละ', { role: 'style' }, { role: 'annotation' }],
          ['2563', 90.50, 'color: #1E5AA8', '90.50%'],
          ['2564', 91.00, 'color: #1E5AA8', '91.00%'],
          ['2565', 91.20, 'color: #1E5AA8', '91.20%'],
          ['2566', 91.30, 'color: #1E5AA8', '91.30%'],
          ['2567', 91.87, 'color: #1E5AA8', '91.87%'],
          ['2568', 92.87, 'color: #C00000', '91.87%']
        ]);

        var options = {
          title: '',
          legend: { position: 'none' },
          chartArea: { left: 0, top: 0, bottom:100, width: '100%', height: '100%' },
          height: 450,
          annotations: { alwaysOutside: false },
          vAxis: { minValue: 90, maxValue: 93, format: 'percent', gridlines: { count: 5 } },
        //   hAxis: { title: 'ปี' },
          bar: { groupWidth: "40%" }
        };

        var chart = new google.visualization.ColumnChart(document.getElementById('chart_div_bar'));
        chart.draw(data, options);

        // วาดเส้นลูกศรไล่ระดับ (ใช้ SVG Overlay)
        google.visualization.events.addListener(chart, 'ready', function () {
          var svg = document.querySelector('#chart_div svg');
          if (svg) {
            var ns = "http://www.w3.org/2000/svg";
            var line = document.createElementNS(ns, 'line');
            line.setAttribute('x1', 100);
            line.setAttribute('y1', 90);
            line.setAttribute('x2', 420);
            line.setAttribute('y2', 40);
            line.setAttribute('stroke', '#9ABFE0');
            line.setAttribute('stroke-width', 12);
            line.setAttribute('marker-end', 'url(#arrow)');

            // สร้าง arrow marker
            var defs = document.createElementNS(ns, 'defs');
            var marker = document.createElementNS(ns, 'marker');
            marker.setAttribute('id', 'arrow');
            marker.setAttribute('markerWidth', '10');
            marker.setAttribute('markerHeight', '10');
            marker.setAttribute('refX', '0');
            marker.setAttribute('refY', '3');
            marker.setAttribute('orient', 'auto');
            var path = document.createElementNS(ns, 'path');
            path.setAttribute('d', 'M0,0 L0,6 L9,3 z');
            path.setAttribute('fill', '#9ABFE0');
            marker.appendChild(path);
            defs.appendChild(marker);
            svg.prepend(defs);

            svg.appendChild(line);
          }
        });
      }

    $(window).resize(function(){
        drawChart();
    });
    </script>
    </head>
    <body>
        <div id="chart_div_bar"></div>
    </body>