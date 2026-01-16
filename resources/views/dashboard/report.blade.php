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

    td.td-total-light {
        background-color: #ffd8d8; color: #000;
        font-weight: 700;
    }

    td.bg-b-light {
        background-color: #cad4ee; font-weight: 700;
    }

    button.btn-round-lg {
        border-radius: 20px;
        background-color: #b6c7f7;
        color: #000;
        font-size: 22px;
    }
    
</style>
@endsection

@section('content')

    <div class="pagetitle">
        <h3 class="topic-first">
            Report
        </h3>
        {{-- <p>
            ข้อมูลล่าสุด วันที่ {{ date('d / m /') }} 2568
        </p> --}}
    </div>

    <section class="section dashboard">

        <div class="row">

            <div class="col-lg-12">
                <div class="row">

                    <div class="col-xxl-12 col-xl-12 pt-3">

                        <div class="row">

                            <div class="col-xxl-8 col-lg-12">
                                <div class="card info-card sales-card card-first" style="height: 950px;">
                                    <div class="card-body">

                                        <h1 class="pt-5 pb-5 text-center">
                                            คะแนนภาพลักษณ์โดยรวมของแบรนด์ “ไปรษณีย์ไทย” <br/>และแบรนด์คู่แข่งหลัก ปี 2568
                                        </h1>

                                        <div class="table-responsive">

                                            <table class="table table-bordered table-striped align-middle">
                                                <thead>
                                                    <tr>
                                                        <th class="align-middle text-center" rowspan="2" style="background-color: #275beb; color: #ffffff;">หัวข้อ</th>
                                                        <th class="text-end" style="width: 15%">
                                                            <img src="{{ asset('images/thaipost.png') }}" height="50">
                                                        </th>
                                                        <th class="align-middle text-center" style="width: 15%">
                                                            <img src="{{ asset('images/kex.png') }}" height="40">
                                                        </th>
                                                        <th class="align-middle text-center" style="width: 15%">
                                                            <img src="{{ asset('images/flash-express-logo.png') }}" height="50">
                                                        </th>
                                                        <th class="align-middle text-center" style="width: 15%">
                                                            <img src="{{ asset('images/j_and_t.png') }}" height="25">
                                                        </th>
                                                    </tr>
                                                    <tr>
                                                        <th class="text-center" colspan="4" style="background-color: #d0daf5; color: #000;">คะแนนภาพลักษณ์ ปี 2568</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                          
                                                <tr>
                                                    <td class="st-col">มีการพัฒนา</td>
                                                    <td class="col-year text-center">4.47</td>
                                                    <td class="col-year text-center">3.35</td>
                                                    <td class="col-year text-center">3.37</td>
                                                    <td class="col-year text-center">3.23</td>
                                                </tr>
                                                <!-- แถวตัวอย่าง 2 -->
                                                <tr>
                                                    <td class="st-col">มีความมั่นคง/น่าเชื่อถือ</td>
                                                    <td class="col-year text-center">4.79</td>
                                                    <td class="col-year text-center">3.32</td>
                                                    <td class="col-year text-center">3.28</td>
                                                    <td class="col-year text-center">3.16</td>
                                                   
                                                   
                                                </tr>
                                                <!-- แถวตัวอย่าง 3 -->
                                                <tr>
                                                    <td class="st-col">มีความสามารถเป็นผู้นำ</td>
                                        
                                                    <td class="col-year text-center">3.31</td>
                                                    
                                                    <td class="col-year text-center">3.24</td>
                                                    
                                                    <td class="col-year text-center">3.13</td>
                                                    <td class="col-year text-center">3.20</td>
                                                    
                                                </tr>
                                                <!-- แถวตัวอย่าง 4 -->
                                                <tr>
                                                    <td class="st-col">มีคุณภาพในการบริการ</td>
                                                   
                                                    <td class="col-year text-center">4.54</td>
                                                   
                                                    <td class="col-year text-center">3.38</td>
                                                    
                                                    <td class="col-year text-center">3.20</td>
                                                    <td class="col-year text-center">3.22</td>
                                                    
                                                </tr>
                                                <!-- แถวตัวอย่าง 5 -->
                                                <tr>
                                                    <td class="st-col">มีเครือข่ายครอบคลุม</td>
                                                    
                                                    <td class="col-year text-center">4.71</td>
                                                   
                                                    <td class="col-year text-center">3.40</td>
                                                    
                                                    <td class="col-year text-center">3.37</td>
                                                   
                                                    <td class="col-year text-center">3.22</td>
                                                    
                                                </tr>
                                                <!-- แถวตัวอย่าง 6 -->
                                                <tr>
                                                    <td class="st-col">มีความทันสมัย</td>
                                                    
                                                    <td class="col-year text-center">4.08</td>
                                                   
                                                    <td class="col-year text-center">3.12</td>
                                                
                                                    <td class="col-year text-center">3.43</td>
                                                    <td class="col-year text-center">3.43</td>
                                                    
                                                </tr>
                                                <!-- แถวตัวอย่าง 7 -->
                                                <tr>
                                                    <td class="st-col">มีจริยธรรมดำเนินธุรกิจ</td>
                                                    
                                                    <td class="col-year text-center">4.59</td>
                                                    
                                                    <td class="col-year text-center">3.31</td>
                                                    
                                                    <td class="col-year text-center">3.25</td>
                                                    
                                                    <td class="col-year text-center">3.18</td>
                                                    
                                                </tr>
                                                <!-- แถวตัวอย่าง 8 -->
                                                <tr>
                                                    <td class="st-col">มีความรับผิดชอบต่อสังคม</td>
                                                    
                                                    <td class="col-year text-center">4.65</td>
                                                   
                                                    <td class="col-year text-center">3.20</td>
                                                    
                                                    <td class="col-year text-center">3.11</td>
                                                   
                                                    <td class="col-year text-center">3.02</td>
                                                    
                                                </tr>
                                                </tbody>
                                                <tfoot>
                                                <tr>
                                                    <td class="sum text-start td-total">ค่าเฉลี่ยภาพลักษณ์</td>
                                                    
                                                    <td class="sum text-center td-total-light">4.58</td>
                                                    
                                                    <td class="sum-2 text-center td-total-light">3.36</td>
                                                   
                                                    <td class="sum-2 text-center td-total-light">3.31</td>
                                                    
                                                    <td class="sum-2 text-center td-total-light">3.20</td>
                                                    
                                                </tr>
                                                <tr>
                                                    <td class="sum text-start td-total">%</td>
                                                    
                                                    <td class="sum text-center td-total-light">91.51 %</td>
                                                    
                                                    <td class="sum-2 text-center td-total-light">67.15 %</td>
                                                   
                                                    <td class="sum-2 text-center td-total-light">66.20 %</td>
                                                   
                                                    <td class="sum-2 text-center td-total-light">63.93 %</td>
                                                    
                                                </tr>
                                                </tfoot>
                                            </table>

                                        </div>
                                        
                                       
                                        
                                    </div>
                                </div>
                            </div>

                            <div class="col-xxl-8 col-lg-12">
                                <div class="card info-card sales-card card-first">
                                    <div class="card-body">

                                        <h1 class="pt-5 pb-5 text-center">
                                            ความรักต่อแบรนด์ไปรษณีย์ไทย ปี 2568
                                        </h1>

                                        <div class="table-responsive">
                                            <table id="tableSub1" class="table" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <th style="width: 5%"></th>
                                                        <th style="width: 10%"></th>
                                                        <th style="width: 30%"></th>
                                                        <th class="text-center" style="width: 22%">รวมทุกกลุ่มยกเว้นกลุ่มคู่แข่งและกลุ่มสังคมและชุมชน</th>
                                                        <th class="text-center" style="width: 14%">ลูกค้า ปณท.</th>
                                                        <th class="text-center" style="width: 14%">ลูกค้าคู่แข่ง</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>4.58</td>
                                                        <td>
                                                            <div class="progress" style="height: 40px;">
                                                                <div class="progress-bar" role="progressbar" 
                                                                    style="width: 80%; font-size: 20px;" 
                                                                    aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        
                                                        <td>
                                                            ความรักต่อแบรนด์ไปรษณีย์ไทย
                                                        </td>
                                                        <td class="text-center bg-b-light">4.58</td>
                                                        <td class="text-center">4.64</td>
                                                        <td class="text-center" style="background-color: #f5cccc">3.76</td>
                                                    </tr>
                                                    <tr>
                                                        <td>4.58</td>
                                                        <td>
                                                            <div class="progress" style="height: 40px;">
                                                                <div class="progress-bar-blue" role="progressbar" 
                                                                    style="width: 80%; font-size: 20px;" 
                                                                    aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        
                                                        <td>
                                                            แบรนด์ไปรษณีย์ไทยทำให้ฉันรู้สึกดี
                                                        </td>
                                                        <td class="text-center bg-b-light">4.58</td>
                                                        <td class="text-center">4.59</td>
                                                        <td class="text-center" style="color: #757575"> n/a </td>
                                                    </tr>

                                                    <tr>
                                                        <td>4.55</td>
                                                        <td>
                                                            <div class="progress" style="height: 40px;">
                                                                <div class="progress-bar-blue" role="progressbar" 
                                                                    style="width: 65%; font-size: 20px;" 
                                                                    aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        
                                                        <td>
                                                            แบรนด์ไปรษณีย์ไทยทำให้ฉันมีความสุขมาก
                                                        </td>
                                                        <td class="text-center bg-b-light">4.55</td>
                                                        <td class="text-center">4.64</td>
                                                        <td class="text-center" style="color: #757575"> n/a </td>
                                                    </tr>


                                                    <tr>
                                                        <td>4.63</td>
                                                        <td>
                                                            <div class="progress" style="height: 40px;">
                                                                <div class="progress-bar-blue" role="progressbar" 
                                                                    style="width: 85%; font-size: 20px;" 
                                                                    aria-valuenow="50" aria-valuemin="0" aria-valuemax="100">
                                                                </div>
                                                            </div>
                                                        </td>
                                                        
                                                        <td>
                                                            ฉันรู้สึกดีกับแบรนด์ไปรษณีย์ไทย
                                                        </td>
                                                        <td class="text-center bg-b-light">4.55</td>
                                                        <td class="text-center">4.64</td>
                                                        <td class="text-center" style="color: #757575"> n/a </td>
                                                    </tr>

                                                </tbody>
                                            </table>
                                        </div>

                                        
                                    
                                    </div>
                                </div>
                            </div>

                            <div class="col-xxl-8 col-lg-12">
                                <div class="card info-card sales-card card-first">
                                    <div class="card-body">
                                        <h1 class="pt-5 pb-5 text-center">
                                            ความผูกพัน และความภักดีต่อ แบรนด์ไปรษณีย์ไทย ปี 2568
                                        </h1>
                                        <div class="table-responsive">

                                            <table class="table table-striped" style="width:100%">
                                                <thead>
                                                    <tr>
                                                        <td class="bg-b-light"></td>
                                                        <td class="text-center bg-b-light">รวมทุกกลุ่มยกเว้นคู่แข่ง</td>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>1. ฉันมีความพึงพอใจต่อภาพลักษณ์ประเทศไทย</td>
                                                        <td class="text-center" style="background-color: #e8ffec;">4.55</td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            2. ฉันจะพูดถึงประเทศไทยในทางที่ดี หรือ<br>
                                                            <span class="text-primary hint ps-3">ฉันมักให้ข้อมูลข่าวสาร/ชี้แจง เมื่อมีคนต่อว่า/ประณามประเทศไทย</span>
                                                        </td>
                                                        <td class="text-center">4.50</td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            3.ฉันมีความยินดีที่จะบอกต่อหรือแนะนำให้ผู้อื่นเข้ามาใช้บริการของประเทศไทย หรือ<br>
                                                            <span class="text-primary hint ps-3">ฉันมีความยินดีที่จะบอกต่อหรือแนะนำให้ผู้อื่นเข้ามาใช้บริการของประเทศไทย</span>
                                                        </td>
                                                        <td class="text-center">4.52</td>
                                                    </tr>
                                                    <tr>
                                                        <td>4.ฉันตั้งใจจะใช้บริการประเทศไทยในอนาคต</td>
                                                        <td class="text-center" style="background-color: #e8ffec;">4.67</td>
                                                    </tr>
                                                    
                                                    <tr class="section-row">
                                                        <th class="text-center bg-secondary text-white">ความภักดี</th>
                                                        <td class="text-center bg-secondary text-white">4.53</td>
                                                    </tr>
                                                   
                                                    <tr>
                                                        <td>
                                                            5.ประเทศไทยทำให้ได้รับความพึงพอใจสม่ำเสมอ หรือ<br>
                                                            <span class="text-primary hint ps-3">ฉันมักทำตามกฎเกณฑ์/แนวทางที่ได้กำหนดร่วมกันกับประเทศไทย</span>
                                                        </td>
                                                        <td class="text-center">4.57</td>
                                                    </tr>
                                                    <tr>
                                                        <td>6.ประเทศไทยปฏิบัติต่อฉันด้วยความเป็นมิตรและสุภาพ</td>
                                                        <td class="text-center" style="background-color: #e8ffec;">4.59</td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            7.ประเทศไทยเป็นองค์กรที่ตอบโจทย์ความต้องการของฉัน หรือ<br>
                                                            <span class="text-primary hint ps-3">ฉันได้ให้ข้อเสนอแนะเพื่อให้ประเทศไทยมีการพัฒนาที่ดีขึ้น</span>
                                                        </td>
                                                        <td class="text-center">4.58</td>
                                                    </tr>
                                                    <tr>
                                                        <td>
                                                            8.ประเทศไทยสามารถแก้ไขปัญหาได้ทันท่วงที หรือ<br>
                                                            <span class="text-primary hint ps-3">เมื่อเกิดปัญหา ฉันพร้อมมีส่วนร่วมในการปรับปรุงแก้ไขด้วย</span>
                                                        </td>
                                                        <td class="text-center" style="background-color: #e8ffec;">4.60</td>
                                                    </tr>
                                              
                                                    <tr class="section-row">
                                                        <th class="bg-secondary text-white text-center">ความผูกพัน</th>
                                                        <td class="bg-secondary text-white text-center">4.58</td>
                                                    </tr>

                                                    </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-xxl-8 col-lg-12">
                                <div class="card info-card sales-card card-first">
                                    <div class="card-body">
                                        <h1 class="pt-5 pb-5 text-center">
                                            ระดับความเชื่อมั่นต่อแบรนด์ไปรษณีย์ไทย ปี 2563- 2568
                                        </h1>
                                        @include('mockup.exam.barThaipost1')
                                    </div>
                                </div>
                            </div>

                            <div class="col-xxl-8 col-lg-12">
                                <div class="card info-card sales-card card-first text-center">
                                    <div class="card-body">
                                        <h1 class="pt-5 text-center">
                                            Top of Mind ต่อแบรนด์ไปรษณีย์ไทย ปี 2564 -2568
                                        </h1>
                                        <button class="text-center mb-5 btn btn-round-lg btn-lg">
                                            กลุ่มลูกค้าหลัก ปณท.
                                        </button>
                                        @include('mockup.exam.barThaipost2')
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>
                
            </div>
        </div>

        


    </section>

    <script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>

    <script src="https://cdn.datatables.net/1.13.3/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.3/js/dataTables.bootstrap5.min.js"></script>

    <script>

        // $(document).ready(function () {

        //     $('#tableSub1').DataTable({
        //         "pageLength": 100,
        //         "paging":   false,
        //         "ordering": false,
        //         "dom": '<"top"f>rt<"bottom"lp><"clear">',
        //     });

        // });

    </script>

@endsection