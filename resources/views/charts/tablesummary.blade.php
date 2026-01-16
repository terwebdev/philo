<?php
    $sChartId = uniqid('table-chart-'); 
?>

@for($i=1; $i<=4; $i++)
    <div class="col-md-6 col-sm-12 col-12 py-2 my-auto mx-auto text-center">
        <div class="card w-50 h-50 bg-light mx-auto">
            <div class="card-header text-white {{Config::get('color.summary_status')[$i]}} font-weight-bold">
                <?php echo __('report.summary_status_'.$i); ?>
            </div>
            <div class="card-body">
                @if(isset($data[$i]))
                    <p class="card-text"><h2><a href="{{ url('/service/'.$type.'/quality/'.$i) }}"><u>{{$data[$i]}}</u></a></h2></p>
                @else
                    <p class="card-text"><h2>-</h2></p>
                @endif
            </div>
        </div>
    </div>
@endfor
