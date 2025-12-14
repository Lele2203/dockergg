@extends('layouts.app')
@section('content')
<div class="container my-5">
    <h3 class="mb-4 font-bold">Kết quả tìm kiếm: Hà Nội đi Sài Gòn</h3>
    
    @for($i=1; $i<=3; $i++)
    <div class="card mb-3 shadow-sm border-l-4 border-green-500">
        <div class="card-body d-flex justify-content-between align-items-center">
            <div>
                <h4 class="font-bold text-lg">08:00 <span class="text-gray-400 text-sm">---- 12h ----></span> 20:00</h4>
                <div class="badge bg-info text-dark">Limousine</div>
                <p class="mb-0 text-sm text-gray-500">Nhà xe Phương Trang</p>
            </div>
            <div class="text-end">
                <h3 class="text-red-600 font-bold">500.000đ</h3>
                <p class="text-sm text-green-600">Còn 5 ghế trống</p>
                <a href="/booking/create" class="btn btn-danger">Chọn chuyến</a>
            </div>
        </div>
    </div>
    @endfor
</div>
@endsection