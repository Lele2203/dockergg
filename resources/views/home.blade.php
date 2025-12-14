@extends('layouts.app')
@section('title', 'Trang chủ')

@section('content')
<div class="bg-blue-600 py-20 text-white text-center">
    <h1 class="text-4xl font-bold mb-4">Bạn muốn đi đâu hôm nay?</h1>
    
    <div class="container bg-white p-4 rounded shadow-lg text-black max-w-4xl mx-auto mt-6">
        <form action="/search" method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label font-bold">Điểm đi</label>
                <select name="start" class="form-select border-blue-300">
                    <option>Hà Nội</option>
                    <option>Đà Nẵng</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label font-bold">Điểm đến</label>
                <select name="end" class="form-select border-blue-300">
                    <option>Hồ Chí Minh</option>
                    <option>Nha Trang</option>
                </select>
            </div>
            <div class="col-md-4 flex items-end">
                <button type="submit" class="btn btn-warning w-100 font-bold text-lg">🔍 TÌM VÉ NGAY</button>
            </div>
        </form>
    </div>
</div>

<div class="container my-5">
    <h2 class="text-2xl font-bold border-l-4 border-blue-500 pl-3 mb-4">Tuyến phổ biến</h2>
    <div class="row">
        @foreach([1,2,3] as $item)
        <div class="col-md-4 mb-3">
            <div class="card shadow-sm hover:shadow-lg transition">
                <img src="https://via.placeholder.com/400x200" class="card-img-top" alt="Bus">
                <div class="card-body">
                    <h5 class="card-title font-bold text-blue-700">Sài Gòn - Đà Lạt</h5>
                    <p class="text-gray-600">Xe Limousine 34 giường</p>
                    <p class="text-red-500 font-bold text-xl">250.000đ</p>
                    <a href="#" class="btn btn-outline-primary w-100">Đặt ngay</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection