@extends('layouts.app')
@section('content')
<div class="container my-5">
    <h3>Quản lý Tuyến đường</h3>
    <div class="row mt-4">
        <div class="col-md-4">
            <div class="card p-3 bg-gray-50">
                <h5 class="font-bold">Tạo tuyến mới</h5>
                <input class="form-control mb-2" placeholder="Điểm đi (VD: Hà Nội)">
                <input class="form-control mb-2" placeholder="Điểm đến (VD: Sapa)">
                <input class="form-control mb-2" placeholder="Khoảng cách (km)">
                <input class="form-control mb-2" placeholder="Giá vé mặc định">
                <button class="btn btn-primary w-100">Thêm tuyến</button>
            </div>
        </div>

        <div class="col-md-8">
            <table class="table table-bordered bg-white">
                <thead>
                    <tr>
                        <th>Tuyến</th>
                        <th>Giá vé</th>
                        <th>Khoảng cách</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Hà Nội <span class="text-blue-500">→</span> Sapa</td>
                        <td>250.000đ</td>
                        <td>300km</td>
                        <td><button class="text-red-500">Xóa</button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection