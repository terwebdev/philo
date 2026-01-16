<div class="card shadow-sm border-0 pagetitle">
    <div class="card-body">
        <h4 class="fw-bold mb-1 pt-3 topic text-start text-md-center">
            ผลการตอบแบบสำรวจโครงการเสริมสร้างพฤติกรรมบุคลากรสู่วัฒนธรรมที่เป็นเลิศประจำปีบัญชี 2568
        </h4>
        <div class="text-muted small text-start text-md-center">
            ข้อมูล ณ วันที่
            <span class="text-success fw-semibold">
            @php
                $month_th = [
                    "01"=>"ม.ค.","02"=>"ก.พ.","03"=>"มี.ค.","04"=>"เม.ย.","05"=>"พ.ค.","06"=>"มิ.ย.",
                    "07"=>"ก.ค.","08"=>"ส.ค.","09"=>"ก.ย.","10"=>"ต.ค.","11"=>"พ.ย.","12"=>"ธ.ค."
                ];

                $d = date("d");
                $m = $month_th[date("m")];
                $y = date("Y") + 543;

                $lastUpdated = "$d $m $y";
            @endphp
                {{ $lastUpdated }}
            </span>
        </div>
    </div>
</div>