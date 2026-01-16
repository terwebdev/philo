@extends('layouts.main' )

@section('content')

    <section class="section dashboard">
        <div class="row d-flex justify-content-center align-items-center">
            <div class="col-xl-12 text-center">
                <h3 class="mt-5">
                    404 not found URL ที่ป้อนไม่ถูกต้อง
                </h3>
                <p>
                    <a href="{{ route('dashboard') }}">กลับไปยังหน้าหลัก</a>
                </p>
            </div>
        </div>
    </section>

@endsection

