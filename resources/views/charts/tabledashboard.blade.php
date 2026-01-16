<?php 
    $sChartId = uniqid('table'); 

    $data = $sData;
    $data2 = $sData2;

    $aFiltered = [];
    if(Session::has('filtered')) {
        $aFiltered = Session::get('filtered');
    }
    $aPeriod = $aFiltered['period'];
    $result = array_map(function($per) {
        return 'p'.$per.'_score';
    }, $aPeriod);

    $modelPeriod = $aEntries['modelPeriod'];

?>

<style>
    .row-25 {
        /* background-color:gray ; */
        height: 150px !important;
    }

    td {
        font-size: calc(100% + 1vw + 1vh) !important;
    }	
	
    table.table-bordered{
        border:1px solid white;
        margin-top:20px;
    }
    table.table-bordered > thead > tr > th{
        border:1px solid white;
    }
    table.table-bordered > tbody > tr > td{
        border:1px solid white;
    }

    thead tr td {
        border: 1px solid white !important;
    }

    thead .header{
        font-family:Verdana, Geneva, Tahoma, sans-serif !important;
    }

    div.vertical
    {
        
        width: 35px;
        transform: rotate(-90deg);
        -webkit-transform: rotate(-90deg); /* Safari/Chrome */
        -moz-transform: rotate(-90deg); /* Firefox */
        -o-transform: rotate(-90deg); /* Opera */
        -ms-transform: rotate(-90deg); /* IE 9 */
        white-space: nowrap;
    }

    td.vertical
    {
        line-height: 15px;
        padding-bottom: 20px;
        height: 100px;
        text-align: left;

    }

    #{{$sChartId}} .color-head{
        background-color: <?php echo $config['color']?> !important;
        color:white;
        font-weight:bold;
    }

    #{{$sChartId}} tr:nth-child(even) {
        background-color: <?php echo $config['color1']?> !important;
    }

    #{{$sChartId}} tr:nth-child(odd) {
        background-color: <?php echo $config['color2']?> !important;
    }

</style>

<div id="desktop-display" class="d-none d-md-block d-lg-none d-none d-lg-block d-xl-none d-none d-xl-block">
    <table id="<?php echo $sChartId;?>" class="table table-bordered">
        <thead>
            <tr>
                <td rowspan="4" class="header color-head" >No</td>
                <td rowspan="4" class="header color-head" >เกณฑ์การประเมินความพึงพอใจ{{$title}} (แสดงผลเป็นรายเดือน)</td>

                @foreach($aPeriod as $period)
                    <td colspan="2" class="header color-head" >
                        {{-- {{Config::get('period.'.$period)}} --}}
                        @foreach($modelPeriod as $mPeriod)
                            @if ($mPeriod->period_id == $period)
                                {{ $mPeriod->period_name }}
                            @endif
                        @endforeach
                    </td>
                @endforeach
            
            </tr>
            <tr>

                @foreach($aPeriod as $period)
                    <td class="header vertical" ><div class="vertical">เป้าหมาย</div></td>
                    <td class="header" >{{isset($sData2[$period]) ? $sData2[$period]['target'] : '-'}}</td>
                @endforeach
                
            </tr>
            <tr>
                @foreach($aPeriod as $period)
                    <td class="header vertical"><div class="vertical">สำเร็จ</div></td>
                    <td class="header" >{{isset($sData2[$period]) ? $sData2[$period]['actual'] : '-'}}</td>
                @endforeach
            </tr>

            <tr>
                @foreach($aPeriod as $period)
                    <td colspan="2" class="header" >คะแนน</td>
                @endforeach
                
            </tr>
        </thead>
        <tbody>
            @foreach($data as $row)

                @if (  $row['ptotal_score'] == 0.00 )
                {{-- fixed 24012024 --}}

                @else
                    <tr>

                        @foreach($row as $key => $col)

                            @if($key =='attr')
                                <td class="row-25 {{$loop->parent->last? 'font-weight-bold' : ''}}">{!! str_replace('q', ' ', $col) !!}</td>
                                <td class="row-25 {{$loop->parent->last? 'font-weight-bold' : ''}}">{{ __('report.'.$prefix.'_'.strtoupper($col).'_text')}}</td>
                            @else

                                @if((in_array($key, $result)||$key=='ptotal_score') )

                                    {{-- for hide --}}
                                    @if ($key=='ptotal_score')

                                    @else
                                        {{-- มีอยู่แล้ว --}}
                                        <td class="row-25 {{$loop->parent->last? 'font-weight-bold' : ''}}" colspan="2">{{isset($col) ? number_format($col,2): '-'}}</td>
                                    @endif

                                @endif

                            @endif

                        @endforeach

                    </tr>
                @endif

                {{-- fixed 24012024 --}}

            @endforeach
        </tbody>
    </table>
</div>

<div id="mobile-display" class="d-block d-sm-none d-none d-sm-block d-md-none">

    <table id="<?php echo $sChartId;?>" class="table table-bordered table-striped">
        <thead>
            <tr>
                <td class="color-head">รอบการโทร</td>
                <td class="color-head">สำเร็จ</td>
                <td class="color-head">เป้าหมาย</td>
            </tr>
        <thead>
        <tbody>
            @foreach($aPeriod as $period)
                <tr>
                    <td class="header color-head" >
                        {{-- {{Config::get('period.'.$period)}} --}}
                        @foreach($modelPeriod as $mPeriod)
                            @if ($mPeriod->period_id == $period)
                                {{ $mPeriod->period_name }}
                            @endif
                        @endforeach
                    </td>
                    <td class="header" >{{isset($sData2[$period]) ? $sData2[$period]['actual'] : '-'}}</td>
                    <td class="header" >{{isset($sData2[$period]) ? $sData2[$period]['target'] : '-'}}</td>
                </tr>    
            @endforeach
        </tbody>
        
    </table>

    <table id="<?php echo $sChartId;?>"class="table table-bordered table-striped">

        @foreach($data as $row)

            <tr>
                <td class="color-head" colspan="2" >{{ __('report.'.$prefix.'_'.strtoupper($row['attr']).'_text')}}</td>
            </tr>

            @foreach($aPeriod as $period)
                <tr>
                    <td>
                        {{-- {{Config::get('period.'.$period)}} --}}
                        @foreach($modelPeriod as $mPeriod)
                            @if ($mPeriod->period_id == $period)
                                {{ $mPeriod->period_name }}
                            @endif
                        @endforeach
                    </td>
                    <td>
                        {{isset($row['p'.$period.'_score']) ? number_format($row['p'.$period.'_score'],2): '-'}}
                    </td> 
                </tr>
            @endforeach
            
        @endforeach

    </table>

</div>