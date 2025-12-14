@extends('layouts.app')
@section('content')
<div class="container my-5">
    <h3>Lịch chạy xe</h3>
    <table class="table table-striped mt-3 bg-white border">
        <thead class="bg-blue-900 text-white">
            <tr>
                <th>Mã chuyến</th>
                <th>Tuyến đường</th>
                <th>Xe thực hiện</th>
                <th>Giờ đi - Giờ đến</th>
                <th>Trạng thái</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>SCH001</td>
                <td>Sài Gòn - Đà Lạt</td>
                <td>51B-999.99 (Limousine)</td>
                <td>
                    <span class="badge bg-success">08:00</span> - 
                    <span class="badge bg-secondary">14:00</span>
                </td>
                <td><span class="text-green-600 font-bold">Đang bán vé</span></td>
            </tr>
        </tbody>
    </table>
</div>
@endsection