<style>

#app{
  padding: 50px 0;
}

.custom-legend{
  cursor: pointer;
}

text.custom-legend-value{
  font-size: 28px;
  fill: black;
  alignment-baseline: hanging;
}
text.custom-legend-title{
  font-size: 15px;
  fill: grey;
  alignment-baseline: hanging;
}

.c3-arc.c3-arc-good,
.custom-legend-color.is-good{
  fill: #00d455 !important;
}
.c3-arc.c3-arc-neutral,
.custom-legend-color.is-neutral{
  fill: #5599ff !important;
}
.c3-arc.c3-arc-bad,
.custom-legend-color.is-bad{
  fill: #ff2a2a !important;
}

</style>

<div id="app" class="container">
    <div id="piechart"></div>
</div>

<script type="text/javascript">

    var allDataset = JSON.parse('<?php echo json_encode($data['data'])?>');
    var oAllDataset = Object.keys(allDataset).map(function(itm) { return allDataset[itm]; });
    var aDataset = [];
    for (i = 0; i < oAllDataset.length; i++) {
        aDataset.push(oAllDataset[i]);
    }

    var color = ["#007bff","#dc3545"];

    var chart = c3.generate({
        bindto: '#piechart',
        data: {
            columns: aDataset,
            type: 'pie'
        },
        legend: {
            show: false
        },
        
        tooltip: {
            position: function (data, width, height, element) {
                return {top: 0, right: 0}
            }
            },
            onrendered: function(){
            var self = this;
            console.log(self)
            
            d3Pie = d3.select('.c3-chart-arcs');
            pieSize = d3Pie.node().getBBox();
            pieTransform = d3.transform(d3Pie.attr("transform")); // credit : http://stackoverflow.com/questions/20340263/d3-retrieve-and-add-to-current-selections-attribute-value

            // MODIFY PIE POSITION
            var posX = 0+pieSize.width/1.5;
            var posY = pieTransform.translate[1];
            d3Pie.attr('transform', 'translate('+posX+','+posY+')')
            }
        });

    // ADD CUSTOM LEGEND
    var d3legend = d3.select('.c3-chart').append('g')
        .attr('transform', 'translate('+(pieSize.width + pieSize.width/3)+',100)')
        .attr('class', 'custom-legend')
        .selectAll('g')
        .data(data)
        .enter()
        .append('g')
        .attr('transform', function(d, i){
            return 'translate(0, '+i*60+')';
        })
        .attr('data-id', function (d) { 
            return d[0]; 
        })
        .on('mouseover', function (id) {
            chart.focus(id);
        })
        .on('mouseout', function (id) {
            chart.revert();
    })

    var legendRect = d3legend.append('rect')
        .attr('class', function(d, i){
        return 'custom-legend-color is-'+d[0];
    })
    .attr('width', 40)
    .attr('height', 40)
    .attr('rx', 4)
    .attr('ry', 4)
    .style('fill', function(d, i){
        return chart.color(d[0])
    });

    var legendValue = d3legend.append('text')
    .attr('class', 'custom-legend-value')
    .attr('x', 50)
    .text(function(d, i){
        return (d[1]/100)*100 + '%';
    });

    var legendTitle = d3legend.append('text')
    .attr('class', 'custom-legend-title')
    .attr('x', 50)
    .attr('y', 30)
    .attr('font-size', '15px')
    .text(function(d, i){
        return d[0];
    });    
</script>