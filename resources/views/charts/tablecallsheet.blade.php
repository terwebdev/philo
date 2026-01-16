<?php 
$sChartId = uniqid('table-chart-'); 

$data = $sData['table'];
$aColor = $sData['color'];
if(count($data)==0){
    echo 'ไม่มีข้อมูล';
}


?>

    @foreach($data as $oData)
        <div class="row mb-3">
            <div class="col-md-3 col-4 text-right my-auto align-middle">
                <span class="header-paragraph-3"> <?php echo __('report.'.$prefix.$oData['status']); ?> </span>
            </div>
            <div class="col-md-6 col-8 col-8 align-self-center">
                <div class="progress" style="height:20px" data-toggle="tooltip" data-placement="top" title="{{$oData['total']}}">
                    <div class="progress-bar-resp" style="width:<?php echo (($oData['total']/$oData['totaldata'])*100).'%';?>;height:20px">
                        <span class="text-white">{{$oData['total']}}</span>
                    </div>
                </div>
            </div>
        </div>
    @endforeach