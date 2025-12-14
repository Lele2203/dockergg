@extends('layouts.app')
@section('content')
<div class="container my-5">
    <div class="d-flex justify-content-between mb-3">
        <h3>Danh sách xe</h3>
        <a href="/admin/buses/create" class="btn btn-primary">+ Thêm xe mới</a>
    </div>
    
    <table class="table table-hover border bg-white shadow-sm">
        <thead class="bg-gray-100">
            <tr>
                <th>ID</th>
                <th>Biển số</th>
                <th>Loại xe</th>
                <th>Số ghế</th>
                <th>Hành động</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td class="font-bold">29B-123.45</td>
                <td>Giường nằm</td>
                <td>40</td>
                <td>
                    <button class="btn btn-sm btn-warning">Sửa</button>
                    <button class="btn btn-sm btn-danger">Xóa</button>
                </td>
            </tr>
            </tbody>
    </table>
</div>
@endsection