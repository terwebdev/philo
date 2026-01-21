@extends('layouts.main' )

@section('content')

    <section class="section dashboard">
        <div class="row d-flex justify-content-center align-items-center">
            <div class="col-xl-12 mt-5 text-center">
                <h3 class="mt-5">
                    403 คุณไม่มีสิทธิ์เข้าถึงหน้านี้
                </h3>
                <p>
                    <a href="{{ route('report') }}">กลับไปยังหน้าหลัก</a>
                </p>
            </div>
        </div>
    </section>

@endsection

