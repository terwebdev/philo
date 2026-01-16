@extends('layouts.main' )

@section('css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">
    <style>

       

        body {
            background-color: #F4F7FE;
        }

        @media only screen and (max-width: 600px) {
            body {
                font-size: 0.8rem !important;
            }
        }

        .apexcharts-menu-icon {
            display: none;
        }

        .topic-first {
            color: #1e9728;
            font-size: 2.2rem;
            font-weight: 600;
        }

        .topic {
            color: #1e9728;
            font-size: 2rem;
            font-weight: 600;
        }


        span.text-progress {
            color: #1e9728;
            font-weight: 600;
        }

        td.text-progress {
            color: #1e9728;
            font-weight: 600;
        }

        td.text-percent {
            font-size: 14px;
        }

        .accordion-button {
            font-size: 32px;
            color: #1e9728;
        }

        th.th2 {
            background-color: #283f7e;
            color: #ffffff;
        }

        td.td-total {
            background-color: #1e9728;
            color: #ffffff;
            font-weight: 700;
        }

        a.text-modal {
            color: #000;
            text-decoration: none;
            cursor: pointer;
        }

        a.text-modal:hover {
            color: #1e9728;
            text-decoration: none;
            cursor: pointer;
        }

        td.red-row {
            color: #1e9728;
        }
        

        
    </style>
@endsection

@section('content')

    <div class="pagetitle text-center pt-5">
        <div class="d-md-flex justify-content-center align-items-center">
            <h2 class="topic-first">
                สำรวจความคิดเห็นของคณะกรรมการที่มีต่อการดูแลบุคลากรของ ธ.ก.ส
            </h2> 
                
        </div>
    </div>

    <nav class="mm">
        <input title="check" type="checkbox" id="check">
        <label for="check" class="checkbtn">
            <i class="bx bx-menu"></i> <span style="font-size: 1.2rem;">เมนูแยกตามส่วนงาน</span>
        </label>
        <div class="nav-mobile w3-animate-right" id="mySideNav">
            
            <ul class="sidebar-nav" id="sidebar-nav">

                @foreach ($menuGroups as $itemMenu)
                
                    <!-- ชั้นที่ 1 -->
                    <li class="nav-item">
                        <a class="nav-link collapsed" data-bs-toggle="collapse" href="#menu-central" aria-expanded="false">
                            <span>{{ $itemMenu->group_number }}</span>
                            <i class="bi bi-chevron-down ms-auto"></i>
                        </a>

                        {{-- <!-- ชั้นที่ 2 -->
                        <ul id="menu-central" class="nav-content collapse" data-bs-parent="#sidebar-nav">

                            <li class="nav-item">
                                <a class="nav-link collapsed sub-menu" data-bs-toggle="collapse" href="#menu-central-office" aria-expanded="false">
                                    <i class="bx bx-chevron-right"></i>
                                    <span>ฝสข.ภาคกลาง</span>
                                </a>

                                <!-- ชั้นที่ 3 -->
                                <ul id="menu-central-office" class="nav-content collapse" data-bs-parent="#menu-central">
                                    <li>
                                        <a href="#">
                                            <i class="bx bx-chevron-right"></i>
                                            <span>กลุ่มงานพัฒนาลูกค้าและชุมชน</span>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <i class="bx bx-chevron-right"></i>
                                            <span>กลุ่มงานพัฒนาชุมชนและสังคม</span>
                                        </a>
                                    </li>
                                </ul>
                            </li>

                        </ul> --}}
                    </li>

                @endforeach

            </ul>

        </div>
    </nav>

    <section class="section dashboard">

        <div class="">
            <div class="row g-3 mt-4">

                <div class="col-12 col-lg-4">
                    <div class="bg-white mb-4 rounded-2">
                        <div class="card-body">

                            <h3 class="text-center pt-5 pb-5 topic">
                                ผลการตอบกลับโดยรวม
                            </h3>
                            @include('mockup.donutOverall',  [
                                'data' => $donutOverall,
                            ])
                            <h3 class="text-center pt-5">
                                จำนวนทั้งหมด <span style="font-weight: 700; color: #1e9728;">
                                    {{ number_format($dataOverAllSuccess) }} </span> / {{ number_format($dataOverAllTarget) }} ราย
                            </h3>

                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-8">
                    <div class="bg-white mb-4 rounded-2 overflow-x-auto">
                        <div class="card-body">
                            <h3 class="text-center pt-5 pb-3 topic">
                                กลุ่มตัวอย่าง 1
                            </h3>
                            <div class="row g-0">
                                <div class="">
                                    <table id="tableSub1" class="table" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th scope="col">#</th>
                                                <th>Name</th>
                                                <th class="text-center" style="min-width: 80px">โควต้า</th>
                                                <th class="text-center" style="min-width: 10%">สำเร็จ</th>
                                                <th style="min-width: 30%">เปอร์เซ็นต์</th>
                                                <th style="min-width: 15%"></th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                                @foreach ($groupMain as $key => $item)

                                                    @php

                                                        $percent = $item->target > 0 
                                                            ? round(($item->success / $item->target) * 100, 2) 
                                                            : 0.00;
                                                        $rowClass = ($percent < 100) ? 'red-row' : ''; 

                                                    @endphp

                                                    <tr style="font-weight: 500;">
                                                        <td>{{ $key + 1 }}</td>
                                                        <td>{{ $item->group_name }}</td>
                                                        <td class="text-center">{{ number_format($item->target) }}</td>
                                                        <td class="text-center {{ $rowClass }}">{{ number_format($item->success) }}</td>

                                                        <td>
                                                            <div class="progress" style="height: 40px;">
                                                                <div class="progress-bar" role="progressbar"
                                                                    style="width: {{ number_format((( $item->success / $item->target ) * 100),2) }}%; font-size: 20px;"
                                                                    aria-valuenow="{{ number_format((( $dataOverAllSuccess / $item->target ) * 100),2) }}" aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-left pt-3 text-percent {{ $rowClass }}">
                                                            @if (number_format(($item->success / $item->target) * 100, 2) == 100.0)
                                                                <span>{{ number_format((( $item->success / $item->target ) * 100),2) }} % </span>
                                                            @else
                                                                <sapn>{{ number_format((( $item->success / $item->target ) * 100),2) }} % </sapn>
                                                            @endif
                                                        </td>
                                                    </tr>

                                                @endforeach


                                                    <tr style="font-weight: 500; font-size: 1.2em">

                                                        <td colspan="2" class="text-center">
                                                            <strong>รวมทั้งหมด</strong>
                                                        </td>
                                                        <td class="text-center"><strong>{{ number_format($dataOverAllTarget) }}</strong></td>
                                                        <td class="text-center"><strong>{{ number_format($dataOverAllSuccess) }}</strong></td>

                                                        <td>
                                                            <div class="progress" style="height: 40px;">
                                                                <div class="progress-bar" role="progressbar"
                                                                    style="width: {{ number_format((( $dataOverAllSuccess / $dataOverAllTarget ) * 100),2) }}%; font-size: 20px;"
                                                                    aria-valuenow="{{ number_format((( $dataOverAllSuccess / $dataOverAllTarget ) * 100),2) }}" aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        <td class="text-left pt-3 text-percent" style="min-width:90px;">
                                                            @if (number_format(($dataOverAllSuccess / $dataOverAllTarget) * 100, 2) == 100.0)
                                                                <span><strong>{{ number_format((( $dataOverAllSuccess / $dataOverAllTarget ) * 100),2) }} % </strong></span>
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
            </div>

            <div class="row g-3 mt-4">

                <div class="survey-area col-lg-12 p-2  rounded-2" style="background-color:white;">

                    <h3 class="text-center pt-5 pb-3 topic">
                        กลุ่มตัวอย่าง 2
                    </h3>

                    <table class="table" style="width:100%" id="tableMain2">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th>Name</th>
                                <th class="text-center" style="min-width: 80px">โควต้า</th>
                                <th class="text-center" style="min-width: 10%">สำเร็จ</th>
                                <th style="min-width: 30%">เปอร์เซ็นต์</th>
                                <th style="min-width: 15%"></th>
                            </tr>
                        </thead>
                        <tbody>

                                @foreach ($groupMainTwo as $key => $item)

                                    @php

                                        $percent = $item->target > 0 
                                            ? round(($item->success / $item->target) * 100, 2) 
                                            : 0.00;
                                        $rowClass = ($percent < 100) ? 'red-row' : ''; 

                                    @endphp

                                    <tr style="font-weight: 500;">
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $item->group_name }}</td>
                                        <td class="text-center">{{ number_format($item->target) }}</td>
                                        <td class="text-center {{ $rowClass }}">{{ number_format($item->success) }}</td>

                                        <td>
                                            <div class="progress" style="height: 40px;">
                                                <div class="progress-bar" role="progressbar"
                                                    style="width: {{ number_format((( $item->success / $item->target ) * 100),2) }}%; font-size: 20px;"
                                                    aria-valuenow="{{ number_format((( $dataOverAllSuccess / $item->target ) * 100),2) }}" aria-valuemin="0" aria-valuemax="100">
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-left pt-3 text-percent {{ $rowClass }}">
                                            @if (number_format(($item->success / $item->target) * 100, 2) == 100.0)
                                                <span>{{ number_format((( $item->success / $item->target ) * 100),2) }} % </span>
                                            @else
                                                <sapn>{{ number_format((( $item->success / $item->target ) * 100),2) }} % </sapn>
                                            @endif
                                        </td>
                                    </tr>

                                @endforeach


                                    {{-- <tr style="font-weight: 500; font-size: 1.2em">

                                        <td colspan="2" class="text-center">
                                            <strong>รวมทั้งหมด</strong>
                                        </td>
                                        <td class="text-center"><strong>{{ number_format($dataOverAllTarget) }}</strong></td>
                                        <td class="text-center"><strong>{{ number_format($dataOverAllSuccess) }}</strong></td>

                                        <td>
                                            <div class="progress" style="height: 40px;">
                                                <div class="progress-bar" role="progressbar"
                                                    style="width: {{ number_format((( $dataOverAllSuccess / $dataOverAllTarget ) * 100),2) }}%; font-size: 20px;"
                                                    aria-valuenow="{{ number_format((( $dataOverAllSuccess / $dataOverAllTarget ) * 100),2) }}" aria-valuemin="0" aria-valuemax="100">
                                                </div>
                                            </div>
                                        </td>
                                        <td class="text-left pt-3 text-percent" style="min-width:90px;">
                                            @if (number_format(($dataOverAllSuccess / $dataOverAllTarget) * 100, 2) == 100.0)
                                                <span><strong>{{ number_format((( $dataOverAllSuccess / $dataOverAllTarget ) * 100),2) }} % </strong></span>
                                            @else
                                                <sapn><strong>{{ number_format((( $dataOverAllSuccess / $dataOverAllTarget ) * 100),2) }} % </strong></sapn>
                                            @endif
                                        </td>
                                    </tr> --}}

                            </tbody>
                    </table>
                    
                </div>

            </div>

            {{-- <div class="row g-3 mt-4">
                <div class="col-12 col-lg-6">
                    <div class="bg-white mb-4 rounded-2 p-4">
                        <div class="card-body">
                            <h3 class="text-center pb-3 topic">
                                กลุ่มตัวอย่างสังคม และชุมชน
                            </h3>

                            <ol class="list-group d-none d-md-block">

                                <li class="list-group-item d-flex justify-content-between align-items-start">
                                    <div class="ms-2 me-auto">
                                        <div class="fw-bold">พื้นที่สำนักงานไปรษณีย์เขต 4 คือ</div>
                                            วิสาหกิจชุมชนกลุ่มพัฒนาอาชีพบ้านห้วยหมากหล่ำ ตำบลทมนางาม <br/> อำเภอโนนสะอาด จังหวัดอุดรราชธานี
                                        </div>
                                    <span class="badge rounded-pill" style="background-color: #ebe6e6; color: #444444; margin-right: 10px;">
                                        โควต้า 25
                                    </span>
                                    <span class="badge rounded-pill" style="background-color: #1e9728;">สำเร็จ 25</span>
                                </li>

                                <li class="list-group-item d-flex justify-content-between align-items-start">
                                    <div class="ms-2 me-auto">
                                        <div class="fw-bold">พื้นที่สำนักงานไปรษณีย์เขต 8 คือ</div>
                                            พื้นที่สำนักงานไปรษณีย์เขต 8 คือ วิสาหกิจชุมชนไข่เค็ม <br/> อสม.ไชยา ตำบลเลม็ด อำเภอไชยา จังหวัดสุราษฎรานี
                                        </div>
                                    <span class="badge rounded-pill" style="background-color: #ebe6e6; color: #444444; margin-right: 10px;">
                                        โควต้า 25
                                    </span>
                                    <span class="badge rounded-pill" style="background-color: #1e9728; ">สำเร็จ 25</span>
                                </li>

                                <li class="list-group-item d-flex justify-content-between align-items-start">
                                    <div class="ms-2 me-auto">
                                        <div class="fw-bold">พื้นที่สำนักงานไปรษณีย์เขต 10 คือ</div>
                                            วิสาหกิจชุมชนข้าวฮางทิพย์ ตำบลนาคำ อำเภอวานรนิวาส <br/>จังหวัดสกลนคร
                                        </div>
                                    <span class="badge rounded-pill" style="background-color: #ebe6e6; color: #444444; margin-right: 10px;">
                                        โควต้า 25
                                    </span>
                                    <span class="badge rounded-pill" style="background-color: #1e9728;">สำเร็จ 25</span>
                                </li>

                            </ol>

                            <div class="text-center mt-3">
                                <h4>
                                    <span class="badge rounded-pill" style="background-color: #ebe6e6; color: #444444; margin-right: 10px;">
                                        รวมทั้งหมด 75
                                    </span>
                                    <span class="badge rounded-pill" style="background-color: #1e9728; ">
                                        สำเร็จ 75
                                    </span>
                                </h4>
                            </div>

                            <div class="d-block d-md-none pt-3 pb-3">
                                <h3 class="text-center p-3" style="font-weight: 700; color:#1e9728; background-color: #f1e5e5;">
                                    พื้นที่สำนักงานไปรษณีย์เขต 4 คือ
                                </h3>
                                <p>
                                    วิสาหกิจชุมชนกลุ่มพัฒนาอาชีพบ้านห้วยหมากหล่ำ <br/>
                                    ตำบลทมนางาม
                                    อำเภอโนนสะอาด <br/>
                                    จังหวัดอุดรราชธานี
                                </p>
                                <p class="text-center" style="font-weight: 700;">
                                    โควต้า 25 / <span class="text-danger">สำเร็จ 25</span>
                                </p>
                                <hr/>
                            </div>

                            <div class="d-block d-md-none pt-3 pb-3">
                                <h3 class="text-center p-3" style="font-weight: 700; color:#1e9728; background-color: #f1e5e5;">
                                    พื้นที่สำนักงานไปรษณีย์เขต 8 คือ
                                </h3>
                                <p>
                                    วิสาหกิจชุมชนไข่เค็ม อสม.ไชยา ตำบลเลม็ด อำเภอไชยา จังหวัดสุราษฎรานี
                                </p>
                                <p class="text-center" style="font-weight: 700;">
                                    โควต้า 25 / <span class="text-danger">สำเร็จ 25</span>
                                </p>
                                <hr/>
                            </div>

                            <div class="d-block d-md-none pt-3 pb-3">
                                <h3 class="text-center p-3" style="font-weight: 700; color:#1e9728; background-color: #f1e5e5;">
                                    พื้นที่สำนักงานไปรษณีย์เขต 10 คือ
                                </h3>
                                <p>
                                    วิสาหกิจชุมชนข้าวฮางทิพย์ ตำบลนาคำ อำเภอวานรนิวาส
                                    จังหวัดสกลนคร
                                </p>
                                <p class="text-center" style="font-weight: 700;">
                                    โควต้า 25 / <span class="text-danger">สำเร็จ 25</span>
                                </p>
                                <hr/>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="col-12 col-lg-6">
                    <div class="bg-white mb-4 rounded-2 p-4 overflow-x-auto">
                        <div class="card-body">
                            <h3 class="text-center pb-3 topic">
                                กลุ่มผู้มีส่วนได้ส่วนเสียอื่น ๆ
                            </h3>
                            <table class="table text-center align-middle" style="">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 50px; background-color: #1e9728; color: #ffffff;">#</th>
                                        <th style="background-color: #1e9728; color: #ffffff;">กลุ่ม</th>
                                        <th style="min-width: 75px; background-color: #1e9728; color: #ffffff;">โควต้า</th>
                                        <th style="min-width: 75px; background-color: #1e9728; color: #ffffff;">สำเร็จ</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>1</td>
                                        <td class="text-start">คู่ค้า</td>
                                        <td>20</td>
                                        <td>23</td>
                                    </tr>
                                    <tr>
                                        <td>2</td>
                                        <td class="text-start">หน่วยงานกำกับ</td>
                                        <td>7</td>
                                        <td>33</td>
                                    </tr>
                                    <tr>
                                        <td>3</td>
                                        <td class="text-start">บริษัทในเครือ ปณท</td>
                                        <td>9</td>
                                        <td>9</td>
                                    </tr>
                                    <tr>
                                        <td>4</td>
                                        <td class="text-start">ผู้ขายสินค้า/บริการ</td>
                                        <td>20</td>
                                        <td>23</td>
                                    </tr>
                                </tbody>
                                <tfoot>
                                    <tr style="font-weight: 700; font-size: 1.2em">
                                        <th colspan="2" class="text-center">รวมทั้งหมด</th>
                                        <th>56</th>
                                        <th>90</th>
                                    </tr>
                                </tfoot>
                                </table>

                        </div>
                    </div>
                </div>
            </div> --}}


            {{-- <div class="row g-3 mt-4">
                <div class="col-12 col-md-6">
                    <div class="bg-white mb-4 rounded-2 p-4">
                        <div class="card-body">
                            <h3 class="text-center pb-3 topic">
                                กลุ่มพนักงาน
                            </h3>

                            <div class="row g-0">

                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">พื้นที่เก็บข้อมูล</th>
                                            <th class="text-center" scope="col" style="min-width: 75px;">โควต้า</th>
                                            <th class="text-center" scope="col" style="min-width: 75px;">สำเร็จ</th>
                                        </tr>
                                    </thead>

                                    @foreach ($subGroup2 as $item)

                                        <tbody>

                                            @if ($item->id == 43)

                                                <tr style="font-weight: 700; font-size: 1em">
                                                    <td style="background-color: #1e9728; color: #ffffff;">{{ $item->group_sub_1 }}</td>
                                                    <td style="background-color: #1e9728; color: #ffffff;" class="text-center">{{ $item->target }}</td>
                                                    <td style="background-color: #1e9728; color: #ffffff;" class="text-center">{{ $item->success }}</td>
                                                </tr>

                                            @elseif ( $item->id == 48 )

                                                <tr>
                                                    <td colspan="3" style="font-weight: 700; font-size: 1.0rem; background-color: #505050; color: #ffffff;">
                                                        รวมสำนักงานใหญ่ และนครหลวง
                                                    </td>
                                                </tr>

                                                <tr>
                                                    <td>{{ $item->group_sub_1 }}</td>
                                                    <td class="text-center">{{ $item->target }}</td>
                                                    <td class="text-center">{{ $item->success }}</td>
                                                </tr>

                                            @elseif ( $item->id == 58 )

                                                <tr style="font-weight: 700; font-size: 1.2em">
                                                    <td style="background-color: #1e9728; color: #ffffff;">รวมทั้งหมด</td>
                                                    <td class="text-center" style="background-color: #1e9728; color: #ffffff;">{{ $item->target }}</td>
                                                    <td class="text-center" style="background-color: #1e9728; color: #ffffff;">{{ number_format($item->success) }}</td>
                                                </tr>


                                            @else

                                                <tr>
                                                    <td>{{ $item->group_sub_1 }}</td>
                                                    <td class="text-center">{{ $item->target }}</td>
                                                    <td class="text-center">{{ $item->success }}</td>
                                                </tr>

                                            @endif

                                        </tbody>

                                    @endforeach
                                        
                                </table>


                            </div>

                        </div>
                    </div>
                </div>

                

            </div> --}}

        </div>

        <script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>



    </section>

    <script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>

    <script src="https://cdn.datatables.net/1.13.3/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.3/js/dataTables.bootstrap5.min.js"></script>

    <script>

        $(document).ready(function () {

            $('#tableMain2').DataTable({
                "pageLength": 50,
                "paging":   true,
                "ordering": true,
            });

            $('#tableMain3').DataTable({
                "pageLength": 50,
                "paging":   true,
                "ordering": true,
            });

        });


       
    </script>


@endsection