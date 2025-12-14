@extends('layouts.app')
@section('content')
<div class="container my-5">
    <h2 class="font-bold text-2xl mb-4">Admin Dashboard</h2>
    <div class="row g-4">
        <div class="col-md-3">
            <div class="card bg-blue-500 text-white p-3 shadow">
                <h3>Tổng doanh thu</h3>
                <p class="text-3xl font-bold">150.000.000đ</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-green-500 text-white p-3 shadow">
                <h3>Vé hôm nay</h3>
                <p class="text-3xl font-bold">45</p>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-yellow-500 text-white p-3 shadow">
                <h3>Số chuyến xe</h3>
                <p class="text-3xl font-bold">12</p>
            </div>
        </div>
    </div>

    <div class="mt-5 d-flex gap-3">
        <a href="/admin/buses" class="btn btn-outline-dark">Quản lý Xe</a>
        <a href="/admin/routes" class="btn btn-outline-dark">Quản lý Tuyến</a>
        <a href="/admin/schedules" class="btn btn-outline-dark">Quản lý Lịch trình</a>
    </div>
</div>
@endsection