<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>
    <script type="text/javascript">
      google.charts.load("current", {packages:["corechart"]});
      google.charts.setOnLoadCallback(drawChart);

      function drawChart() {
        var data = google.visualization.arrayToDataTable([
          ['ปี', 'ร้อยละ', { role: 'style' }, { role: 'annotation' }],
          ['2564', 93.30, 'color: #1E5AA8', '93.30%'],
          ['2565', 97.20, 'color: #1E5AA8', '97.20%'],
          ['2566', 98.00, 'color: #1E5AA8', '98.00%'],
          ['2567', 98.50, 'color: #1E5AA8', '98.50%'],
          ['2568', 99.54, 'color: #C00000', '99.55%']
        ]);

        var options = {
          title: '',
          legend: { position: 'none' },
          chartArea: { left: 0, top: 0, bottom:100, width: '100%', height: '100%' },
            height: 450,
          annotations: { alwaysOutside: false },
          vAxis: { minValue: 92, maxValue: 100, format: 'percent' },
          hAxis: { title: '' },
          bar: { groupWidth: "40%" }
        };

        var chart = new google.visualization.ColumnChart(document.getElementById('chart_div22'));
        chart.draw(data, options);

        // ใส่สัญลักษณ์ + สีเขียว บนแท่งปี 2567
        google.visualization.events.addListener(chart, 'ready', function () {
          var svg = document.querySelector('#chart_div svg');
          if (svg) {
            var ns = "http://www.w3.org/2000/svg";
            var circle = document.createElementNS(ns, 'circle');
            circle.setAttribute('cx', 360);  // ตำแหน่ง X (อาจต้องปรับ)
            circle.setAttribute('cy', 70);   // ตำแหน่ง Y (อาจต้องปรับ)
            circle.setAttribute('r', 12);
            circle.setAttribute('fill', 'green');

            var plus = document.createElementNS(ns, 'text');
            plus.setAttribute('x', 360);
            plus.setAttribute('y', 75);
            plus.setAttribute('text-anchor', 'middle');
            plus.setAttribute('fill', 'white');
            plus.setAttribute('font-size', '18px');
            plus.setAttribute('font-weight', 'bold');
            plus.textContent = '+';

            svg.appendChild(circle);
            svg.appendChild(plus);
          }
        });
      }

    $(window).resize(function(){
        drawChart();
    });

    </script>
  </head>
  <body>
    <div id="chart_div22"></div>
  </body>