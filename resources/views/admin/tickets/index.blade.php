@extends('layouts.app')
@section('content')
<div class="container my-5">
    <h3>Quản lý Vé đặt</h3>
    
    <div class="d-flex gap-2 my-3">
        <button class="btn btn-sm btn-outline-primary active">Tất cả</button>
        <button class="btn btn-sm btn-outline-warning">Chưa thanh toán</button>
        <button class="btn btn-sm btn-outline-success">Đã thanh toán</button>
    </div>

    <div class="table-responsive">
        <table class="table table-hover bg-white shadow-sm rounded">
            <thead>
                <tr>
                    <th>Khách hàng</th>
                    <th>SĐT</th>
                    <th>Chuyến</th>
                    <th>Ghế</th>
                    <th>Trạng thái</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Nguyễn Văn B</td>
                    <td>0912345678</td>
                    <td>HN - HP (14:00)</td>
                    <td><span class="badge bg-purple-500">B4</span></td>
                    <td><span class="badge bg-warning text-dark">Chờ thanh toán</span></td>
                    <td>
                        <button class="btn btn-sm btn-success">Duyệt</button>
                        <button class="btn btn-sm btn-danger">Hủy</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection