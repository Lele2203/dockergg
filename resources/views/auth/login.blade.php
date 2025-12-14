@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-center align-items-center" style="height: 80vh;">
    <div class="card shadow-lg p-5" style="width: 400px;">
        <h2 class="text-center font-bold text-blue-900 mb-4">ĐĂNG NHẬP</h2>
        <form method="POST" action="/login">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" placeholder="admin@example.com">
            </div>
            <div class="mb-3">
                <label class="form-label">Mật khẩu</label>
                <input type="password" name="password" class="form-control">
            </div>
            <button class="btn btn-primary w-100 font-bold py-2 mt-2">LOGIN</button>
            <div class="text-center mt-3">
                <a href="#" class="text-sm text-gray-500 hover:text-blue-500">Quên mật khẩu?</a>
            </div>
        </form>
    </div>
</div>
@endsection