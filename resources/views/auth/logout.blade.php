@extends('customer.layouts.app')

@section('title', 'ออกจากระบบสำเร็จ')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-body text-center">
                    <i class="bi bi-check-circle display-1 text-success mb-3"></i>
                    <h3 class="mb-3">ออกจากระบบสำเร็จ</h3>
                    <p class="text-muted">ขอบคุณณ์ในการใช้บริการของเราม</p>
                    <div class="mt-4">
                        <a href="/" class="btn btn-primary">
                            <i class="bi bi-house-door me-2"></i>กลับไปหน้าแรก
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
