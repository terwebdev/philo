@extends('layouts.main' )

@section('css')
<style>
    @media only screen and (min-width: 1280px) and (max-width: 1440px)
    { 
        .saiText {
            font-size: 12px;
        }
    }

    .apexcharts-menu-icon {
        display: none;
    }

    @font-face {
        font-family: 'DB Ozone X'; /* ตั้งชื่อฟอนต์ที่คุณต้องการเรียกใช้ */
        src: url('DB Ozone X v3.2.woff2') format('woff2'); /* ระบุที่อยู่ของไฟล์ฟอนต์ */
        font-weight: normal;
        font-style: normal;
        /* คุณสามารถเพิ่ม src สำหรับฟอร์แมตอื่นๆ เช่น .woff, .ttf เพื่อการรองรับที่กว้างขึ้น */
        /* src: url('DB Ozone X v3.2.woff') format('woff'),
                url('DB Ozone X v3.2.ttf') format('truetype'); */
    }


    body {
        font-family: 'DB Ozone X', sans-serif; /* กำหนดให้ body ใช้ฟอนต์ DB Ozone X */
        font-size: 24px;
        background: #f6f9ff;
        color: #444444;

        
    }

    @media only screen and (max-width: 800px) {
        body {
           transform: scale(0.95);
            transform-origin: top; /* Optional: Adjust the origin of the transformation */
            align-items: center
        }

        th {
            font-size: 14px;
        }
    }

    .topic-first {
        color: #ff3333;
        font-size: 40px;
        font-weight: 600;
        font-family: 'DB Ozone X', sans-serif;
    }

    .topic {
        color: #ff3333;
        font-size: 36px;
        font-weight: 600;
        font-family: 'DB Ozone X', sans-serif;
    }

    h5 {
        font-size: 28px;
        font-weight: 500;
    }

    span.text-progress {
        color: #ff3333;
        font-weight: 600;
    }

    td.text-progress {
        color: #ff3333;
        font-weight: 600;
    }

    .accordion-button {
        font-size: 32px;
        color: #ff3333;
    }

    th.th2 {
        background-color: #283f7e; color: #ffffff;
    }

    td.td-total {
        background-color: #ff3333; color: #ffffff;
        font-weight: 700;
    }

    a.text-modal {
        color: #000;
        text-decoration: none;
        cursor: pointer;
    }

    a.text-modal:hover {
        color: #ff3333;
        text-decoration: none;
        cursor: pointer;
    }


    
</style>
@endsection

@section('content')

    <div class="pagetitle text-center pt-5">
        <h3 class="topic-first">
            การประเมินผลภาพลักษณ์แบรนด์ “ไปรษณีย์ไทย” ปี 2568
        </h3>
    </div>

    <section class="section dashboard">

        <div class="row">

            <div class="col-lg-12">
                <div class="row">

                    <div class="col-xxl-12 col-xl-12 pt-3">

                        <div class="row">

                            <div class="col-xxl-4 col-xl-12">
                                <div class="card info-card sales-card card-first" style="height: 815px;">
                                    <div class="card-body">
                                        
                                        <h3 class="text-center pt-5 pb-5 topic">
                                            ผลการตอบกลับโดยรวม
                                        </h3>
                                        @include('mockup.donutOverall',  [
                                            'data' => $donutOverall,
                                        ])
                                        <h3 class="text-center pt-5">
                                            จำนวนทั้งหมด <span class="topic" style="font-weight: 700;">{{ number_format($dataOverAllSuccess) }} </span> / {{ number_format($dataOverAllTarget) }} ราย
                                        </h3>
                                        
                                    </div>
                                </div>
                            </div>

                            <div class="col-xxl-8 col-md-12">
                                <div class="card card-first">
                                    <div class="card-body">
                                        <h3 class="text-center pt-5 pb-3 topic">
                                            กลุ่มตัวอย่าง
                                        </h3>
                                        <div class="row g-0">
                                            <div class="table-responsive">
                                                    <table id="tableSub1" class="table" style="width:100%">
                                                        <thead>
                                                            <tr>
                                                                <th scope="col">#</th>
                                                                <th>Name</th>
                                                                <th class="text-center">โควต้า</th>
                                                                <th class="text-center">สำเร็จ</th>
                                                                <th style="width: 15%">เปอร์เซ็นต์สำเร็จ</th>
                                                                <th style="width: 15%"></th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>

                                                            @foreach ( $groupMain as $key => $item )

                                                                <tr style="font-weight: 500;">
                                                                    <td>{{ $key + 1 }}</td>
                                                                    <td>{{ $item->group_name }}</td>
                                                                    <td class="text-center">{{ number_format($item->target) }}</td>
                                                                    <td class="text-progress text-center">{{ number_format($item->success) }}</td>
                                                                    
                                                                    <td>
                                                                        <div class="progress" style="height: 40px;">
                                                                            <div class="progress-bar" role="progressbar" 
                                                                                style="width: {{ number_format((( $item->success / $item->target ) * 100),2) }}%; font-size: 20px;" 
                                                                                aria-valuenow="{{ number_format((( $dataOverAllSuccess / $item->target ) * 100),2) }}" aria-valuemin="0" aria-valuemax="100">
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td class="text-left pt-3">
                                                                        @if ( number_format((( $item->success / $item->target ) * 100),2) == 100.00 ) 
                                                                            <span class="text-danger">{{ number_format((( $item->success / $item->target ) * 100),2) }} % </span>
                                                                        @else
                                                                            <sapn>{{ number_format((( $item->success / $item->target ) * 100),2) }} % </sapn>
                                                                        @endif
                                                                    </td>
                                                                </tr>

                                                            @endforeach


                                                                <tr style="font-weight: 500;">

                                                                    <td colspan="2" class="text-center">
                                                                        <strong>ทั้งหมด</strong>
                                                                    </td>
                                                                    <td class="text-center"><strong>{{ number_format($dataOverAllTarget) }}</strong></td>
                                                                    <td class="text-progress text-center"><strong>{{ number_format($dataOverAllSuccess) }}</strong></td>
                                                                    
                                                                    <td>
                                                                        <div class="progress" style="height: 40px;">
                                                                            <div class="progress-bar" role="progressbar" 
                                                                                style="width: {{ number_format((( $dataOverAllSuccess / $dataOverAllTarget ) * 100),2) }}%; font-size: 20px;" 
                                                                                aria-valuenow="{{ number_format((( $dataOverAllSuccess / $dataOverAllTarget ) * 100),2) }}" aria-valuemin="0" aria-valuemax="100">
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td class="text-left pt-3">
                                                                        @if ( number_format((( $dataOverAllSuccess / $dataOverAllTarget ) * 100),2) == 100.00 ) 
                                                                            <span class="text-danger"><strong>{{ number_format((( $dataOverAllSuccess / $dataOverAllTarget ) * 100),2) }} % </strong></span>
                                                                        @else
                                                                            <sapn><strong>{{ number_format((( $dataOverAllSuccess / $dataOverAllTarget ) * 100),2) }} % </strong></sapn>
                                                                        @endif
                                                                    </td>
                                                                </tr>

                                                        </tbody>

                                                    </table>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xxl-12 col-md-12">
                                <div class="card card-first">
                                    <div class="card-body">
                                        
                                        <h3 class="text-center pt-5 pb-3 topic">
                                           ความคืบหน้าการเก็บข้อมูลเชิงปริมาณ
                                        </h3>

                                        <div class="row g-0">

                                            <!-- Desktop Table -->
                                            <div class="d-none d-lg-block">
                                                <table id="desktopTable" class="table table-bordered table-striped text-center" style="overflow-x: scroll;">
                                                    <thead>
                                                        <tr style="background-color:#e74c3c; color:white;">
                                                            <th rowspan="3" style="background-color:#FF3333; color:white; min-width:20rem">
                                                                พื้นที่ทำการสำรวจ</th>
                                                            <th colspan="4" style="background-color:#FF3333; color:white;">ลูกค้า ปณท</th>
                                                            <th colspan="4" style="background-color:#FF3333; color:white;">ลูกค้าคู่แข่ง</th>
                                                            <th colspan="4" style="background-color:#FF3333; color:white;">รวมทั้งหมด</th>
                                                            <th colspan="2" rowspan="2" style="background-color:#FF3333; color:white;">รวมทั้งหมด</th>
                                                        </tr>
                                                        <tr>
                                                            <th colspan="2" style="background-color:#2F5596; color:white;">ประชาชน</th>
                                                            <th colspan="2" style="background-color:#2F5596; color:white;">e-Commerce</th>
                                                            <th colspan="2" style="background-color:#2F5596; color:white;">ประชาชน</th>
                                                            <th colspan="2" style="background-color:#2F5596; color:white;">e-Commerce</th>
                                                            <th colspan="2" style="background-color:#2F5596; color:white;">ประชาชน</th>
                                                            <th colspan="2" style="background-color:#2F5596; color:white;">e-Commerce</th>
                                                        </tr>
                                                        <tr style="background-color:#3498db; color:white;">
                                                            <th>โควตา</th>
                                                            <th>สำเร็จ</th>
                                                            <th>โควตา</th>
                                                            <th>สำเร็จ</th>
                                                            <th>โควตา</th>
                                                            <th>สำเร็จ</th>
                                                            <th>โควตา</th>
                                                            <th>สำเร็จ</th>
                                                            <th>โควตา</th>
                                                            <th>สำเร็จ</th>
                                                            <th>โควตา</th>
                                                            <th>สำเร็จ</th>
                                                            <th>โควตา</th>
                                                            <th>สำเร็จ</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody></tbody>
                                                </table>
                                            </div>

                                            <!-- Mobile Tabs Table -->
                                            <div class="d-lg-none">
                                                <ul class="nav nav-tabs mb-3" id="mobileTabs">
                                                    <li class="nav-item">
                                                        <button class="nav-link active" data-columns="pt,pt_e" data-names="ประชาชน,e-Commerce">ลูกค้า
                                                            ปณท</button>
                                                    </li>
                                                    <li class="nav-item">
                                                        <button class="nav-link" data-columns="competitor,competitor_e"
                                                            data-names="ประชาชน,e-Commerce">ลูกค้าคู่แข่ง</button>
                                                    </li>
                                                    <li class="nav-item">
                                                        <button class="nav-link" data-columns="total,total_e"
                                                            data-names="ประชาชน,e-Commerce">รวมทั้งหมด</button>
                                                    </li>
                                                </ul>
                                                <table class="table table-bordered table-striped" id="mobileTable">
                                                    <thead id="mobileHeader"></thead>
                                                    <tbody id="mobileBody"></tbody>
                                                </table>
                                            </div>

                                        </div>

                                    </div>
                                </div>
                            </div>

                            <div class="col-xxl-6 col-xl-12">
                                <div class="card info-card sales-card card-first">
                                    <div class="card-body">
                                        <h3 class="text-center pt-5 pb-3 topic">
                                            กลุ่มตัวอย่างสังคม และชุมชน
                                        </h3>

                                        <ol class="list-group d-none d-md-block">

                                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                                <div class="ms-2 me-auto">
                                                    <div class="fw-bold">พื้นที่สำนักงานไปรษณีย์เขต 4 คือ</div>
                                                        วิสาหกิจชุมชนกลุ่มพัฒนาอาชีพบ้านห้วยหมากหล่ำ ตำบลทมนางาม <br/> อำเภอโนนสะอาด จังหวัดอุดรราชธานี
                                                    </div>
                                                <span class="badge rounded-pill" style="background-color: #ebe6e6; font-size: 22px; color: #444444; margin-right: 10px;">
                                                    โควต้า 25
                                                </span>
                                                <span class="badge rounded-pill" style="background-color: #ff3333; font-size: 22px;">สำเร็จ -</span>
                                            </li>

                                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                                <div class="ms-2 me-auto">
                                                    <div class="fw-bold">พื้นที่สำนักงานไปรษณีย์เขต 8 คือ</div>
                                                        พื้นที่สำนักงานไปรษณีย์เขต 8 คือ วิสาหกิจชุมชนไข่เค็ม <br/> อสม.ไชยา ตำบลเสม็ด อำเภอไชยา จังหวัดสุราษฎรานี
                                                    </div>
                                                <span class="badge rounded-pill" style="background-color: #ebe6e6; font-size: 22px; color: #444444; margin-right: 10px;">
                                                    โควต้า 25
                                                </span>
                                                <span class="badge rounded-pill" style="background-color: #ff3333; font-size: 22px;">สำเร็จ 25</span>
                                            </li>

                                            <li class="list-group-item d-flex justify-content-between align-items-start">
                                                <div class="ms-2 me-auto">
                                                    <div class="fw-bold">พื้นที่สำนักงานไปรษณีย์เขต 10 คือ</div>
                                                        วิสาหกิจชุมชนข้าวฮางทิพย์ ตำบลนาคำ อำเภอวานรนิวาส <br/>จังหวัดสกลนคร 
                                                    </div>
                                                <span class="badge rounded-pill" style="background-color: #ebe6e6; font-size: 22px; color: #444444; margin-right: 10px;">
                                                    โควต้า 25
                                                </span>
                                                <span class="badge rounded-pill" style="background-color: #ff3333; font-size: 22px;">สำเร็จ 25</span>
                                            </li>
                                            
                                        </ol>

                                        <div class="text-center mt-3">
                                            <h4>
                                                <span class="badge rounded-pill" style="background-color: #ebe6e6; font-size: 28px; color: #444444; margin-right: 10px;">
                                                    รวมทั้งหมด 75 
                                                </span>
                                                <span class="badge rounded-pill" style="background-color: #ff3333; font-size: 28px;">
                                                    สำเร็จ 50
                                                </span>
                                            </h4>
                                        </div>

                                        <div class="d-block d-md-none pt-3 pb-3">
                                            <h3 class="text-center p-3" style="font-weight: 700; color:#ff3333; background-color: #f1e5e5;">
                                                พื้นที่สำนักงานไปรษณีย์เขต 4 คือ
                                            </h3>
                                            <p>
                                                วิสาหกิจชุมชนกลุ่มพัฒนาอาชีพบ้านห้วยหมากหล่ำ <br/>
                                                ตำบลทมนางาม 
                                                อำเภอโนนสะอาด <br/>
                                                จังหวัดอุดรราชธานี
                                            </p>
                                            <p class="text-center" style="font-weight: 700;">
                                                โควต้า 25 / สำเร็จ -
                                            </p>
                                            <hr/>
                                        </div>

                                        <div class="d-block d-md-none pt-3 pb-3">
                                            <h3 class="text-center p-3" style="font-weight: 700; color:#ff3333; background-color: #f1e5e5;">
                                                พื้นที่สำนักงานไปรษณีย์เขต 8 คือ
                                            </h3>
                                            <p>
                                                วิสาหกิจชุมชนไข่เค็ม อสม.ไชยา ตำบลเสม็ด อำเภอไชยา จังหวัดสุราษฎรานี
                                            </p>
                                            <p class="text-center" style="font-weight: 700;">
                                                โควต้า 25 / สำเร็จ 25
                                            </p>
                                            <hr/>
                                        </div>

                                        <div class="d-block d-md-none pt-3 pb-3">
                                            <h3 class="text-center p-3" style="font-weight: 700; color:#ff3333; background-color: #f1e5e5;">
                                                พื้นที่สำนักงานไปรษณีย์เขต 10 คือ
                                            </h3>
                                            <p>
                                                วิสาหกิจชุมชนข้าวฮางทิพย์ ตำบลนาคำ อำเภอวานรนิวาส
                                                จังหวัดสกลนคร
                                            </p>
                                            <p class="text-center" style="font-weight: 700;">
                                                โควต้า 25 / สำเร็จ 25
                                            </p>
                                            <hr/>
                                        </div>
                                                                                
                                    </div>
                                </div>
                            </div>

                             <div class="col-xxl-6 col-xl-12">
                                <div class="card info-card sales-card card-first">
                                    <div class="card-body">
                                        <h3 class="text-center pt-5 pb-3 topic">
                                            กลุ่มผู้มีส่วนได้ส่วนเสียอื่น ๆ
                                        </h3>
                                        <table class="table table-bordered text-center align-middle" style="font-size: 1.5rem;">
                                            <thead class="table-light">
                                                <tr>
                                                <th style="width: 50px;">#</th>
                                                <th>กลุ่มผู้มีส่วนได้ส่วนเสียอื่น ๆ</th>
                                                <th>โควต้า</th>
                                                <th>สำเร็จ</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                <td>1</td>
                                                <td class="text-start">คู่ค้า</td>
                                                <td>20</td>
                                                <td>5</td>
                                                </tr>
                                                <tr>
                                                <td>2</td>
                                                <td class="text-start">หน่วยงานกำกับ</td>
                                                <td>7</td>
                                                <td>11</td>
                                                </tr>
                                                <tr>
                                                <td>3</td>
                                                <td class="text-start">บริษัทในเครือ ปณท</td>
                                                <td>9</td>
                                                <td>0</td>
                                                </tr>
                                                <tr>
                                                <td>4</td>
                                                <td class="text-start">ผู้ขายสินค้า/บริการ</td>
                                                <td>20</td>
                                                <td>0</td>
                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr class="text-white" style="background-color:#003366; font-size: 1.5rem;">
                                                <th colspan="2" class="text-center">รวมทั้งหมด</th>
                                                <th>56</th>
                                                <th>16</th>
                                                </tr>
                                            </tfoot>
                                            </table>
                                    </div>
                                </div>
                             </div>

                            <div class="col-xxl-6 col-xl-12">
                                <div class="card info-card sales-card card-first">
                                    <div class="card-body">
                                        <h3 class="text-center pt-5 pb-3 topic">
                                            กลุ่มพนักงาน
                                        </h3>

                                        <div class="row g-0">

                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th scope="col">พื้นที่เก็บข้อมูล</th>
                                                        <th class="text-center" scope="col">โควต้า</th>
                                                        <th class="text-center" scope="col">สำเร็จ</th>
                                                    </tr>
                                                </thead>

                                                @foreach ( $subGroup2 as $item )

                                                    <tbody>

                                                        @if ( $item->id == 43)

                                                            <tr style="font-weight: 700; font-size: 1.2em">
                                                                <td style="background-color: #ff3333; color: #ffffff;">{{ $item->group_sub_1 }}</td>
                                                                <td style="background-color: #ff3333; color: #ffffff;" class="text-center">{{ $item->target }}</td>
                                                                <td style="background-color: #ff3333; color: #ffffff;" class="text-center">{{ $item->success }}</td>
                                                            </tr>

                                                        @elseif ( $item->id == 48 )
                                                           
                                                            <tr>
                                                                <td colspan="3" style="font-weight: 700; font-size: 24px;">รวมสำนักงานใหญ่ และนครหลวง</td>
                                                            </tr>

                                                            <tr>
                                                                <td>{{ $item->group_sub_1 }}</td>
                                                                <td class="text-center">{{ $item->target }}</td>
                                                                <td class="text-danger text-center">{{ $item->success }}</td>
                                                            </tr>
                                                        @else

                                                            <tr>
                                                                <td>{{ $item->group_sub_1 }}</td>
                                                                <td class="text-center">{{ $item->target }}</td>
                                                                <td class="text-danger text-center">{{ $item->success }}</td>
                                                            </tr>

                                                        @endif

                                                    </tbody>
                                        
                                                @endforeach
                                                    <tr>
                                                        <td><strong>รวมทั้งหมด</strong></td>
                                                        <td class="text-center"><strong>854</strong></td>
                                                        <td class="text-center"><strong>982</strong></td>
                                                    </tr>
                                            </table>
                                            
                              
                                        </div>

                                    </div>
                                </div>
                            </div>


                           

                            

                        </div>

                    </div>

                </div>

                
                
            </div>
        </div>


        <!-- Modal -->
        <div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="modalTitle" style="font-weight: 800;">Modal title</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">

                        <div class="subBody" id="subId1">

                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        
                                        <th scope="col">เขต</th>
                                        <th scope="col">จังหวัด</th>
                                        <th scope="col">ปณ.</th>
                                        <th scope="col">โควต้า</th>
                                        <th scope="col">สำเร็จ</th>
                                    </tr>
                                </thead>

                                @foreach ( $subId1 as $item )

                                    <tbody class="show_{{$item->id}}">
                                        <tr>
                                            
                                            <td>{{ $item->group_sub_1 }}</td>
                                            <td>{{ $item->group_sub_2 }}</td>
                                            <td>{{ $item->group_sub_3 }}</td>
                                            <td>{{ $item->target }}</td>
                                            <td class="text-danger">{{ $item->success }}</td>
                                        </tr>
                                    </tbody>
                        
                                @endforeach
                            </table>

                        </div>

                       
                        <div class="subBody" id="subId2">
                            
                           <table class="table table-striped">
                                <thead>
                                    <tr>
                                        
                                        <th scope="col">เขต</th>
                                        <th scope="col">จังหวัด</th>
                                        <th scope="col">ปณ.</th>
                                        <th scope="col">โควต้า</th>
                                        <th scope="col">สำเร็จ</th>
                                    </tr>
                                </thead>

                                @foreach ( $subId2 as $item )

                                    <tbody class="show_{{$item->id}}">
                                        <tr>
                                            
                                            <td>{{ $item->group_sub_1 }}</td>
                                            <td>{{ $item->group_sub_2 }}</td>
                                            <td>{{ $item->group_sub_3 }}</td>
                                            <td>{{ $item->target }}</td>
                                            <td class="text-danger">{{ $item->success }}</td>
                                        </tr>
                                    </tbody>
                        
                                @endforeach
                            </table>

                        </div>

                        <div class="subBody" id="subId3">
                            
                           <table class="table table-striped">
                                <thead>
                                    <tr>
                                        
                                        <th scope="col">เขต</th>
                                        <th scope="col">จังหวัด</th>
                                        <th scope="col">ปณ.</th>
                                        <th scope="col">โควต้า</th>
                                        <th scope="col">สำเร็จ</th>
                                    </tr>
                                </thead>

                                @foreach ( $subId3 as $item )

                                    <tbody class="show_{{$item->id}}">
                                        <tr>
                                            
                                            <td>{{ $item->group_sub_1 }}</td>
                                            <td>{{ $item->group_sub_2 }}</td>
                                            <td>{{ $item->group_sub_3 }}</td>
                                            <td>{{ $item->target }}</td>
                                            <td class="text-danger">{{ $item->success }}</td>
                                        </tr>
                                    </tbody>
                        
                                @endforeach
                            </table>
                        </div>

                        <div class="subBody" id="subId4">
                            
                           <table class="table table-striped">
                                <thead>
                                    <tr>
                                        
                                        <th scope="col">เขต</th>
                                        <th scope="col">จังหวัด</th>
                                        <th scope="col">ปณ.</th>
                                        <th scope="col">โควต้า</th>
                                        <th scope="col">สำเร็จ</th>
                                    </tr>
                                </thead>

                                @foreach ( $subId4 as $item )

                                    <tbody class="show_{{$item->id}}">
                                        <tr>
                                            
                                            <td>{{ $item->group_sub_1 }}</td>
                                            <td>{{ $item->group_sub_2 }}</td>
                                            <td>{{ $item->group_sub_3 }}</td>
                                            <td>{{ $item->target }}</td>
                                            <td class="text-danger">{{ $item->success }}</td>
                                        </tr>
                                    </tbody>
                        
                                @endforeach
                            </table>

                        </div>

                        <div class="subBody" id="subId5">
                            
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        
                                        <th scope="col">เขต</th>
                                        <th scope="col">จังหวัด</th>
                                        <th scope="col">ปณ.</th>
                                        <th scope="col">โควต้า</th>
                                        <th scope="col">สำเร็จ</th>
                                    </tr>
                                </thead>

                                @foreach ( $subId5 as $item )

                                    <tbody class="show_{{$item->id}}">
                                        <tr>
                                            
                                            <td>{{ $item->group_sub_1 }}</td>
                                            <td>{{ $item->group_sub_2 }}</td>
                                            <td>{{ $item->group_sub_3 }}</td>
                                            <td>{{ $item->target }}</td>
                                            <td class="text-danger">{{ $item->success }}</td>
                                        </tr>
                                    </tbody>
                        
                                @endforeach
                            </table>

                        </div>

                        <div class="subBody" id="subId6">
                            
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        
                                        <th scope="col">เขต</th>
                                        <th scope="col">จังหวัด</th>
                                        <th scope="col">ปณ.</th>
                                        <th scope="col">โควต้า</th>
                                        <th scope="col">สำเร็จ</th>
                                    </tr>
                                </thead>

                                @foreach ( $subId6 as $item )

                                    <tbody class="show_{{$item->id}}">
                                        <tr>
                                            
                                            <td>{{ $item->group_sub_1 }}</td>
                                            <td>{{ $item->group_sub_2 }}</td>
                                            <td>{{ $item->group_sub_3 }}</td>
                                            <td>{{ $item->target }}</td>
                                            <td class="text-danger">{{ $item->success }}</td>
                                        </tr>
                                    </tbody>
                        
                                @endforeach
                            </table>

                        </div>

                        <div class="subBody" id="subId7">
                            
                           <table class="table table-striped">
                                <thead>
                                    <tr>
                                        
                                        <th scope="col">เขต</th>
                                        <th scope="col">จังหวัด</th>
                                        <th scope="col">ปณ.</th>
                                        <th scope="col">โควต้า</th>
                                        <th scope="col">สำเร็จ</th>
                                    </tr>
                                </thead>

                                @foreach ( $subId7 as $item )

                                    <tbody class="show_{{$item->id}}">
                                        <tr>
                                            
                                            <td>{{ $item->group_sub_1 }}</td>
                                            <td>{{ $item->group_sub_2 }}</td>
                                            <td>{{ $item->group_sub_3 }}</td>
                                            <td>{{ $item->target }}</td>
                                            <td class="text-danger">{{ $item->success }}</td>
                                        </tr>
                                    </tbody>
                        
                                @endforeach
                            </table>

                        </div>

                        <div class="subBody" id="subId8">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        
                                        <th scope="col">เขต</th>
                                        <th scope="col">จังหวัด</th>
                                        <th scope="col">ปณ.</th>
                                        <th scope="col">โควต้า</th>
                                        <th scope="col">สำเร็จ</th>
                                    </tr>
                                </thead>

                                @foreach ( $subId8 as $item )

                                    <tbody class="show_{{$item->id}}">
                                        <tr>
                                            
                                            <td>{{ $item->group_sub_1 }}</td>
                                            <td>{{ $item->group_sub_2 }}</td>
                                            <td>{{ $item->group_sub_3 }}</td>
                                            <td>{{ $item->target }}</td>
                                            <td class="text-danger">{{ $item->success }}</td>
                                        </tr>
                                    </tbody>
                        
                                @endforeach
                            </table>
                        </div>

                        <div class="subBody" id="subId9">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        
                                        <th scope="col">เขต</th>
                                        <th scope="col">จังหวัด</th>
                                        <th scope="col">ปณ.</th>
                                        <th scope="col">โควต้า</th>
                                        <th scope="col">สำเร็จ</th>
                                    </tr>
                                </thead>

                                @foreach ( $subId9 as $item )

                                    <tbody class="show_{{$item->id}}">
                                        <tr>
                                            
                                            <td>{{ $item->group_sub_1 }}</td>
                                            <td>{{ $item->group_sub_2 }}</td>
                                            <td>{{ $item->group_sub_3 }}</td>
                                            <td>{{ $item->target }}</td>
                                            <td class="text-danger">{{ $item->success }}</td>
                                        </tr>
                                    </tbody>
                        
                                @endforeach
                            </table>
                        </div>

                        <div class="subBody" id="subId10">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        
                                        <th scope="col">เขต</th>
                                        <th scope="col">จังหวัด</th>
                                        <th scope="col">ปณ.</th>
                                        <th scope="col">โควต้า</th>
                                        <th scope="col">สำเร็จ</th>
                                    </tr>
                                </thead>

                                @foreach ( $subId10 as $item )

                                    <tbody class="show_{{$item->id}}">
                                        <tr>
                                            
                                            <td>{{ $item->group_sub_1 }}</td>
                                            <td>{{ $item->group_sub_2 }}</td>
                                            <td>{{ $item->group_sub_3 }}</td>
                                            <td>{{ $item->target }}</td>
                                            <td class="text-danger">{{ $item->success }}</td>
                                        </tr>
                                    </tbody>
                        
                                @endforeach
                            </table>
                        </div>

                        <div class="subBody" id="subId11">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        
                                        <th scope="col">เขต</th>
                                        <th scope="col">จังหวัด</th>
                                        <th scope="col">ปณ.</th>
                                        <th scope="col">โควต้า</th>
                                        <th scope="col">สำเร็จ</th>
                                    </tr>
                                </thead>

                                @foreach ( $subId11 as $item )

                                    <tbody class="show_{{$item->id}}">
                                        <tr>
                                            
                                            <td>{{ $item->group_sub_1 }}</td>
                                            <td>{{ $item->group_sub_2 }}</td>
                                            <td>{{ $item->group_sub_3 }}</td>
                                            <td>{{ $item->target }}</td>
                                            <td class="text-danger">{{ $item->success }}</td>
                                        </tr>
                                    </tbody>
                        
                                @endforeach
                            </table>
                        </div>


                        <div class="subBody" id="subId12">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        
                                        <th scope="col">เขต</th>
                                        <th scope="col">จังหวัด</th>
                                        <th scope="col">ปณ.</th>
                                        <th scope="col">โควต้า</th>
                                        <th scope="col">สำเร็จ</th>
                                    </tr>
                                </thead>

                                @foreach ( $subId12 as $item )

                                    <tbody class="show_{{$item->id}}">
                                        <tr>
                                            
                                            <td>{{ $item->group_sub_1 }}</td>
                                            <td>{{ $item->group_sub_2 }}</td>
                                            <td>{{ $item->group_sub_3 }}</td>
                                            <td>{{ $item->target }}</td>
                                            <td class="text-danger">{{ $item->success }}</td>
                                        </tr>
                                    </tbody>
                        
                                @endforeach
                            </table>
                        </div>


                        <div class="subBody" id="subId13">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        
                                        <th scope="col">เขต</th>
                                        <th scope="col">จังหวัด</th>
                                        <th scope="col">ปณ.</th>
                                        <th scope="col">โควต้า</th>
                                        <th scope="col">สำเร็จ</th>
                                    </tr>
                                </thead>

                                @foreach ( $subId13 as $item )

                                    <tbody class="show_{{$item->id}}">
                                        <tr>
                                            
                                            <td>{{ $item->group_sub_1 }}</td>
                                            <td>{{ $item->group_sub_2 }}</td>
                                            <td>{{ $item->group_sub_3 }}</td>
                                            <td>{{ $item->target }}</td>
                                            <td class="text-danger">{{ $item->success }}</td>
                                        </tr>
                                    </tbody>
                        
                                @endforeach
                            </table>
                        </div>

                        <div class="subBody" id="subId14">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        
                                        <th scope="col">เขต</th>
                                        <th scope="col">จังหวัด</th>
                                        <th scope="col">ปณ.</th>
                                        <th scope="col">โควต้า</th>
                                        <th scope="col">สำเร็จ</th>
                                    </tr>
                                </thead>

                                @foreach ( $subId14 as $item )

                                    <tbody class="show_{{$item->id}}">
                                        <tr>
                                            
                                            <td>{{ $item->group_sub_1 }}</td>
                                            <td>{{ $item->group_sub_2 }}</td>
                                            <td>{{ $item->group_sub_3 }}</td>
                                            <td>{{ $item->target }}</td>
                                            <td class="text-danger">{{ $item->success }}</td>
                                        </tr>
                                    </tbody>
                        
                                @endforeach

                            </table>
                        </div>
                        
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        


    </section>

    <script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>

    <script src="https://cdn.datatables.net/1.13.3/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.3/js/dataTables.bootstrap5.min.js"></script>

    <script>

        const getModal = document.querySelectorAll('.get-modal');

        getModal.forEach(element => {
            element.onclick = function() {

                const dataId = element.getAttribute('data-id');
                const dataTitle = element.getAttribute('data-title');

                $("#modalTitle").text(dataTitle)

                // hideSubBody()

                switch(dataId) {

                    case "1":

                        showOnly("subId1")
                        break;

                    case "2":

                        showOnly("subId2")
                        break;

                    case "3":

                        showOnly("subId3")
                        break;

                    case "4":
                        showOnly("subId4");
                        break;

                    case "5":
                        showOnly("subId5");
                        break;

                    case "6":
                        showOnly("subId6");
                        break;

                    case "7":
                        showOnly("subId11");
                        break;
                        
                    case "8":
                        showOnly("subId12");
                        break;

                    case "9":
                        showOnly("subId13");
                        break;

                    case "10":
                        showOnly("subId7");
                        break;

                    case "11":
                        showOnly("subId8");
                        break;

                    case "12":
                        showOnly("subId9");
                        break;

                    case "13":
                        showOnly("subId10");
                        break;

                    case "14":
                        showOnly("subId14");
                        break;

                    default:

                }

            };
        });


        function showOnly(id) {
            // ซ่อนทุกตัวที่มี class subBody
            document.querySelectorAll('.subBody').forEach(el => {
                el.style.display = 'none';
            });

            // แสดงเฉพาะ id ที่ส่งมา
            const target = document.getElementById(id);
            if (target) {
                target.style.display = 'block';
            }
        }

        function hideSubBody() {
            document.querySelectorAll('.subBody').forEach(el => {
                el.style.display = 'none'; // ซ่อน
            });
        }

    </script>

        <script>
        document.addEventListener('DOMContentLoaded', function() {
            const data = [{
                    type: 'header',
                    title: 'สายงานปฏิบัติการนครหลวง'
                },
                {
                    type: 'data',
                    area: 'สำนักงานไปรษณีย์นครหลวง 1',
                    pt: {
                        quota: 35,
                        success: 37
                    },
                    pt_e: {
                        quota: 30,
                        success: 30
                    },
                    competitor: {
                        quota: 30,
                        success: 26
                    },
                    competitor_e: {
                        quota: 30,
                        success: 28
                    },
                    total: {
                        quota: 65,
                        success: 63
                    },
                    total_e: {
                        quota: 60,
                        success: 58
                    }
                },
                {
                    type: 'data',
                    area: 'สำนักงานไปรษณีย์นครหลวง 2',
                    pt: {
                        quota: 35,
                        success: 35
                    },
                    pt_e: {
                        quota: 30,
                        success: 30
                    },
                    competitor: {
                        quota: 30,
                        success: 30
                    },
                    competitor_e: {
                        quota: 30,
                        success: 31
                    },
                    total: {
                        quota: 65,
                        success: 65
                    },
                    total_e: {
                        quota: 60,
                        success: 61
                    }
                },
                {
                    type: 'data',
                    area: 'สำนักงานไปรษณีย์นครหลวง 3',
                    pt: {
                        quota: 35,
                        success: 36
                    },
                    pt_e: {
                        quota: 30,
                        success: 14
                    },
                    competitor: {
                        quota: 30,
                        success: 0
                    },
                    competitor_e: {
                        quota: 30,
                        success: 0
                    },
                    total: {
                        quota: 65,
                        success: 36
                    },
                    total_e: {
                        quota: 60,
                        success: 14
                    }
                },
                {
                    type: 'data',
                    area: 'สำนักงานไปรษณีย์นครหลวง 4',
                    pt: {
                        quota: 35,
                        success: 32
                    },
                    pt_e: {
                        quota: 30,
                        success: 8
                    },
                    competitor: {
                        quota: 30,
                        success: 18
                    },
                    competitor_e: {
                        quota: 30,
                        success: 4
                    },
                    total: {
                        quota: 65,
                        success: 50
                    },
                    total_e: {
                        quota: 60,
                        success: 12
                    }
                },
                {
                    type: 'header',
                    title: 'ด้านปฏิบัติการภูมิภาค 1'
                },
                {
                    type: 'data',
                    area: 'สำนักงานไปรษณีย์เขต 1',
                    pt: {
                        quota: 34,
                        success: 36
                    },
                    pt_e: {
                        quota: 30,
                        success: 30
                    },
                    competitor: {
                        quota: 30,
                        success: 26
                    },
                    competitor_e: {
                        quota: 30,
                        success: 25
                    },
                    total: {
                        quota: 64,
                        success: 62
                    },
                    total_e: {
                        quota: 60,
                        success: 55
                    }
                },
                {
                    type: 'data',
                    area: 'สำนักงานไปรษณีย์เขต 2',
                    pt: {
                        quota: 34,
                        success: 29
                    },
                    pt_e: {
                        quota: 30,
                        success: 11
                    },
                    competitor: {
                        quota: 30,
                        success: 12
                    },
                    competitor_e: {
                        quota: 30,
                        success: 0
                    },
                    total: {
                        quota: 64,
                        success: 41
                    },
                    total_e: {
                        quota: 60,
                        success: 11
                    }
                },
                {
                    type: 'data',
                    area: 'สำนักงานไปรษณีย์เขต 7',
                    pt: {
                        quota: 34,
                        success: 22
                    },
                    pt_e: {
                        quota: 30,
                        success: 14
                    },
                    competitor: {
                        quota: 30,
                        success: 16
                    },
                    competitor_e: {
                        quota: 30,
                        success: 7
                    },
                    total: {
                        quota: 64,
                        success: 38
                    },
                    total_e: {
                        quota: 60,
                        success: 21
                    }
                },
                {
                    type: 'data',
                    area: 'สำนักงานไปรษณีย์เขต 8',
                    pt: {
                        quota: 34,
                        success: 34
                    },
                    pt_e: {
                        quota: 30,
                        success: 26
                    },
                    competitor: {
                        quota: 30,
                        success: 28
                    },
                    competitor_e: {
                        quota: 30,
                        success: 19
                    },
                    total: {
                        quota: 64,
                        success: 62
                    },
                    total_e: {
                        quota: 60,
                        success: 45
                    }
                },
                {
                    type: 'data',
                    area: 'สำนักงานไปรษณีย์เขต 9',
                    pt: {
                        quota: 34,
                        success: 0
                    },
                    pt_e: {
                        quota: 30,
                        success: 0
                    },
                    competitor: {
                        quota: 30,
                        success: 0
                    },
                    competitor_e: {
                        quota: 30,
                        success: 0
                    },
                    total: {
                        quota: 64,
                        success: 0
                    },
                    total_e: {
                        quota: 60,
                        success: 0
                    }
                },
                {
                    type: 'header',
                    title: 'ด้านปฏิบัติการภูมิภาค 2'
                },
                {
                    type: 'data',
                    area: 'สำนักงานไปรษณีย์เขต 3',
                    pt: {
                        quota: 34,
                        success: 34
                    },
                    pt_e: {
                        quota: 30,
                        success: 27
                    },
                    competitor: {
                        quota: 30,
                        success: 30
                    },
                    competitor_e: {
                        quota: 31,
                        success: 64
                    },
                    total: {
                        quota: 64,
                        success: 64
                    },
                    total_e: {
                        quota: 60,
                        success: 58
                    }
                },
                {
                    type: 'data',
                    area: 'สำนักงานไปรษณีย์เขต 4',
                    pt: {
                        quota: 34,
                        success: 31
                    },
                    pt_e: {
                        quota: 30,
                        success: 17
                    },
                    competitor: {
                        quota: 30,
                        success: 23
                    },
                    competitor_e: {
                        quota: 30,
                        success: 11
                    },
                    total: {
                        quota: 64,
                        success: 54
                    },
                    total_e: {
                        quota: 60,
                        success: 28
                    }
                },
                {
                    type: 'data',
                    area: 'สำนักงานไปรษณีย์เขต 5',
                    pt: {
                        quota: 34,
                        success: 30
                    },
                    pt_e: {
                        quota: 30,
                        success: 13
                    },
                    competitor: {
                        quota: 30,
                        success: 11
                    },
                    competitor_e: {
                        quota: 30,
                        success: 4
                    },
                    total: {
                        quota: 64,
                        success: 41
                    },
                    total_e: {
                        quota: 60,
                        success: 17
                    }
                },
                {
                    type: 'data',
                    area: 'สำนักงานไปรษณีย์เขต 6',
                    pt: {
                        quota: 34,
                        success: 35
                    },
                    pt_e: {
                        quota: 30,
                        success: 29
                    },
                    competitor: {
                        quota: 30,
                        success: 29
                    },
                    competitor_e: {
                        quota: 30,
                        success: 27
                    },
                    total: {
                        quota: 64,
                        success: 64
                    },
                    total_e: {
                        quota: 60,
                        success: 56
                    }
                },
                {
                    type: 'data',
                    area: 'สำนักงานไปรษณีย์เขต 10',
                    pt: {
                        quota: 34,
                        success: 23
                    },
                    pt_e: {
                        quota: 30,
                        success: 20
                    },
                    competitor: {
                        quota: 30,
                        success: 19
                    },
                    competitor_e: {
                        quota: 30,
                        success: 20
                    },
                    total: {
                        quota: 64,
                        success: 42
                    },
                    total_e: {
                        quota: 60,
                        success: 40
                    }
                },
            ];

            const totals = {
                pt: {
                    quota: 0,
                    success: 0
                },
                pt_e: {
                    quota: 0,
                    success: 0
                },
                competitor: {
                    quota: 0,
                    success: 0
                },
                competitor_e: {
                    quota: 0,
                    success: 0
                },
                total: {
                    quota: 0,
                    success: 0
                },
                total_e: {
                    quota: 0,
                    success: 0
                }
            };

            data.forEach(row => {
                if (row.type === 'data') {
                    for (let key in totals) {
                        totals[key].quota += row[key].quota;
                        totals[key].success += row[key].success;
                    }
                }
            });



            // -------- Desktop Table --------
            const desktopTbody = document.querySelector('#desktopTable tbody');
            desktopTbody.innerHTML = '';
            data.forEach(row => {
                if (row.type === 'header') {
                    const trHeader = document.createElement('tr');
                    trHeader.innerHTML =
                        `<td colspan="1" style="font-weight:bold; text-align:left; background-color:#3A3131; color:white;">${row.title}</td>`;
                    desktopTbody.appendChild(trHeader);
                } else if (row.type === 'data') {
                    const tr = document.createElement('tr');
                    tr.innerHTML = `
                        <td class="text-start">${row.area}</td>
                        <td>${row.pt.quota}</td><td>${row.pt.success}</td>
                        <td>${row.pt_e.quota}</td><td>${row.pt_e.success}</td>
                        <td>${row.competitor.quota}</td><td>${row.competitor.success}</td>
                        <td>${row.competitor_e.quota}</td><td>${row.competitor_e.success}</td>
                        <td>${row.total.quota}</td><td>${row.total.success}</td>
                        <td>${row.total_e.quota}</td><td>${row.total_e.success}</td>
                        <td>${row.total.quota + row.total_e.quota}</td>
                        <td>${row.total.success + row.total_e.success}</td>`;
                    desktopTbody.appendChild(tr);
                }
            });

            const trTotal = document.createElement('tr');
            trTotal.innerHTML = `
                <td class="text-start">รวม</td>
                <td>${totals.pt.quota}</td><td>${totals.pt.success}</td>
                <td>${totals.pt_e.quota}</td><td>${totals.pt_e.success}</td>
                <td>${totals.competitor.quota}</td><td>${totals.competitor.success}</td>
                <td>${totals.competitor_e.quota}</td><td>${totals.competitor_e.success}</td>
                <td>${totals.total.quota}</td><td>${totals.total.success}</td>
                <td>${totals.total_e.quota}</td><td>${totals.total_e.success}</td>
                <td>${totals.total.quota + totals.total_e.quota}</td>
                <td>${totals.total.success + totals.total_e.success}</td>`;
            desktopTbody.appendChild(trTotal);
            // -------- Mobile Table --------
            const tabs = document.querySelectorAll('#mobileTabs .nav-link');
            const header = document.getElementById('mobileHeader');
            const tbody = document.getElementById('mobileBody');

            function renderMobileTable(columns, names) {
                header.innerHTML = '';

                const tr1 = document.createElement('tr');
                const thArea = document.createElement('th');
                thArea.textContent = 'พื้นที่ทำการสำรวจ';
                thArea.rowSpan = 3;
                thArea.style.backgroundColor = '#FF3333';
                thArea.style.color = 'white';
                thArea.style.verticalAlign = 'middle';
                thArea.style.textAlign = 'center';
                tr1.appendChild(thArea);

                const thGroup = document.createElement('th');
                thGroup.colSpan = columns.length * 2;
                thGroup.textContent =
                    columns[0].includes('pt') ? 'ลูกค้า ปณท' :
                    columns[0].includes('competitor') ? 'ลูกค้าคู่แข่ง' : 'รวมทั้งหมด';
                thGroup.style.backgroundColor = '#FF3333';
                thGroup.style.color = 'white';
                thGroup.style.textAlign = 'center';
                thGroup.style.verticalAlign = 'middle';
                tr1.appendChild(thGroup);
                header.appendChild(tr1);

                const tr2 = document.createElement('tr');
                columns.forEach((col, i) => {
                    const th = document.createElement('th');
                    th.colSpan = 2;
                    th.textContent = names[i];
                    th.style.backgroundColor = '#2F5596';
                    th.style.color = 'white';
                    th.style.textAlign = 'center';
                    th.style.verticalAlign = 'middle';
                    tr2.appendChild(th);
                });
                header.appendChild(tr2);

                const tr3 = document.createElement('tr');
                columns.forEach(() => {
                    const thQuota = document.createElement('th');
                    thQuota.textContent = 'โควตา';
                    thQuota.style.textAlign = 'center';
                    const thSuccess = document.createElement('th');
                    thSuccess.textContent = 'สำเร็จ';
                    thSuccess.style.textAlign = 'center';
                    tr3.appendChild(thQuota);
                    tr3.appendChild(thSuccess);
                });
                header.appendChild(tr3);

                tbody.innerHTML = '';
                data.forEach(row => {
                    if (row.type === 'header') {
                        const trHeader = document.createElement('tr');
                        trHeader.innerHTML =
                            `<td colspan="${columns.length * 2 + 1}" style="font-weight:bold; text-align:left; background-color:#3A3131; color:white;">${row.title}</td>`;
                        tbody.appendChild(trHeader);
                    } else if (row.type === 'data') {
                        const tr = document.createElement('tr');
                        const tdArea = document.createElement('td');
                        tdArea.textContent = row.area;
                        tr.appendChild(tdArea);
                        columns.forEach(key => {
                            const tdQuota = document.createElement('td');
                            tdQuota.textContent = row[key].quota;
                            tdQuota.classList.add('text-center');
                            const tdSuccess = document.createElement('td');
                            tdSuccess.textContent = row[key].success;
                            tdSuccess.classList.add('text-center');
                            tr.appendChild(tdQuota);
                            tr.appendChild(tdSuccess);
                        });
                        tbody.appendChild(tr);
                    }
                });

    // --- เพิ่มแถวรวม (Total) ---
    const trTotal = document.createElement('tr');
    const tdTotalLabel = document.createElement('td');
    tdTotalLabel.textContent = 'รวม';
    trTotal.appendChild(tdTotalLabel);

    columns.forEach(key => {
        const tdQuota = document.createElement('td');
        tdQuota.textContent = totals[key].quota;
        tdQuota.classList.add('text-center');
        const tdSuccess = document.createElement('td');
        tdSuccess.textContent = totals[key].success;
        tdSuccess.classList.add('text-center');
        trTotal.appendChild(tdQuota);
        trTotal.appendChild(tdSuccess);
    });

    tbody.appendChild(trTotal);
}

            renderMobileTable(['pt', 'pt_e'], ['ประชาชน', 'e-Commerce']);

            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    tabs.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                    const cols = this.dataset.columns.split(',');
                    const names = this.dataset.names.split(',');
                    renderMobileTable(cols, names);
                });
            });
        });
    </script>

@endsection