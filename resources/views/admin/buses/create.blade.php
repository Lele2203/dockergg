@extends('layouts.app')
@section('content')
<div class="container my-5 max-w-2xl">
    <div class="card shadow p-4">
        <h3 class="font-bold mb-4">Thêm xe mới</h3>
        <form action="/admin/buses" method="POST">
            @csrf
            <div class="mb-3">
                <label>Biển số xe</label>
                <input type="text" name="license_plate" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Loại xe</label>
                <select name="type" class="form-select">
                    <option>Ghế ngồi</option>
                    <option>Giường nằm</option>
                    <option>Limousine</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Số ghế</label>
                <input type="number" name="total_seats" class="form-control" value="40">
            </div>
            <button class="btn btn-success w-100">Lưu lại</button>
        </form>
    </div>
</div>
@endsection