@extends('admin.layouts.app')

@section('title', 'ใบเสร็จการจอง')

@section('content')
<div class="container my-5">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('hotel.home') }}">หน้าแรก</a></li>
                    <li class="breadcrumb-item active">ใบเสร็จ</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-check-circle me-2"></i>การจองสำเร็จ!</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-success">
                        <i class="bi bi-check-circle me-2"></i>
                        ขอบคุณสำหรับการจองห้องพักของเรา เราได้รับการชำระเงินเรียบร้อยแล้ว
                    </div>

                    <!-- ข้อมูลการจอง -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6><i class="bi bi-person me-2"></i>ข้อมูลผู้จอง</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>ชื่อ:</strong></td>
                                    <td>{{ $booking->customer_name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>เบอร์โทรศัพท์:</strong></td>
                                    <td>{{ $booking->customer_phone }}</td>
                                </tr>
                                <tr>
                                    <td><strong>อีเมล:</strong></td>
                                    <td>{{ $booking->customer_email }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="bi bi-house-door me-2"></i>ข้อมูลห้องพัก</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>ห้อง:</strong></td>
                                    <td>{{ $booking->room->name_room }}</td>
                                </tr>
                                <tr>
                                    <td><strong>ประเภท:</strong></td>
                                    <td>{{ $booking->room->type_label }}</td>
                                </tr>
                                <tr>
                                    <td><strong>ราคา/คืน:</strong></td>
                                    <td>฿{{ number_format($booking->room->price, 2) }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- วันที่และราคา -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6><i class="bi bi-calendar me-2"></i>วันที่เข้าพัก</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>เช็คอิน:</strong></td>
                                    <td>{{ $booking->check_in->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>เช็คเอาท์:</strong></td>
                                    <td>{{ $booking->check_out->format('d/m/Y') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>จำนวนคืน:</strong></td>
                                    <td>{{ $booking->nights }} คืน</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h6><i class="bi bi-cash me-2"></i>รายละเอียดการชำระเงิน</h6>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>ราคาต่อคืน:</strong></td>
                                    <td>฿{{ number_format($booking->room->price, 2) }}</td>
                                </tr>
                                <tr>
                                    <td><strong>จำนวนคืน:</strong></td>
                                    <td>{{ $booking->nights }} คืน</td>
                                </tr>
                                <tr>
                                    <td><strong>รวมทั้งหมด:</strong></td>
                                    <td class="text-danger fw-bold">฿{{ number_format($booking->total_price, 2) }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- ข้อมูลการชำระเงิน -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h6><i class="bi bi-credit-card me-2"></i>ข้อมูลการชำระเงิน</h6>
                            <div class="bg-light p-3 rounded">
                                <p class="mb-2"><strong>วันที่ชำระเงิน:</strong> {{ $booking->payment_confirmed_at->format('d/m/Y H:i') }}</p>
                                <p class="mb-2"><strong>สถานะ:</strong> <span class="badge bg-success">ชำระเงินแล้ว</span></p>
                                <p class="mb-0"><strong>เลขที่การจอง:</strong> #{{ $booking->id }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- ปุ่มดำเนินการ -->
                    <div class="d-flex justify-content-between">
                        <button onclick="window.print()" class="btn btn-outline-primary">
                            <i class="bi bi-printer me-2"></i>พิมพ์ใบเสร็จ
                        </button>
                        <a href="{{ route('hotel.home') }}" class="btn btn-primary">
                            <i class="bi bi-house me-2"></i>กลับหน้าแรก
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
