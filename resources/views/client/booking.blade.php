@extends('layouts.app')
@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-md-6">
            <div class="card p-4">
                <h4 class="font-bold mb-3 text-center">Sơ đồ xe (Tầng 1)</h4>
                <div class="grid grid-cols-3 gap-3 justify-items-center">
                    <div class="col-span-3 border p-2 w-full text-center bg-gray-200 mb-4">Tài xế</div>
                    
                    @for($i=1; $i<=15; $i++)
                        <button class="btn btn-outline-secondary w-16 h-16 m-1 {{ $i==3 ? 'bg-red-500 text-white disabled' : '' }}">
                            A{{ $i }}
                        </button>
                    @endfor
                </div>
                <div class="mt-3 d-flex justify-content-center gap-3">
                    <span class="badge bg-secondary">Trống</span>
                    <span class="badge bg-red-500">Đã đặt</span>
                    <span class="badge bg-primary">Đang chọn</span>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-4 shadow-lg sticky-top" style="top: 20px;">
                <h4 class="font-bold text-blue-800">Thông tin khách hàng</h4>
                <form>
                    <div class="mb-3">
                        <label>Họ tên</label>
                        <input type="text" class="form-control" placeholder="Nguyễn Văn A">
                    </div>
                    <div class="mb-3">
                        <label>Số điện thoại</label>
                        <input type="text" class="form-control" placeholder="09xxxx">
                    </div>
                    <div class="alert alert-info">
                        Ghế đang chọn: <strong>A5, A6</strong><br>
                        Tổng tiền: <strong>500.000đ</strong>
                    </div>
                    <button class="btn btn-success w-100 py-2 font-bold uppercase">Xác nhận đặt vé</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection