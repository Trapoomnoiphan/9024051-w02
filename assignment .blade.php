@extends('layouts.master')

@section('title', 'งานที่ได้รับมอบหมาย - ตารางติดตามสถานะ')
@section('nav-assignment', 'active')

@section('content')
<div class="card border-0 shadow-sm p-4">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
        <div>
            <h2 class="fw-bold text-dark mb-1">ตารางติดตามงาน (Assignment Tracker)</h2>
            <p class="text-muted mb-0">แสดงข้อมูลรายการการบ้านและสถานะความคืบหน้าประจำวิชา</p>
        </div>
        <span class="badge bg-danger fs-6 py-2 px-3">รวมทั้งหมด: 3 งาน</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle border">
            <thead class="table-dark">
                <tr>
                    <th scope="col" class="text-center" style="width: 8%;">สัปดาห์</th>
                    <th scope="col" style="width: 25%;">หัวข้องาน</th>
                    <th scope="col">รายละเอียดงานที่ต้องทำ</th>
                    <th scope="col" class="text-center" style="width: 15%;">กำหนดส่ง</th>
                    <th scope="col" class="text-center" style="width: 15%;">สถานะ</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="text-center fw-bold">1</td>
                    <td><span class="text-primary fw-semibold">Environment Setup</span></td>
                    <td>ติดตั้ง PHP 8.2, Composer, สภาพแวดล้อมการทำงาน และรันคำสั่งเปิดเซิร์ฟเวอร์จำลองเพื่อทดสอบหน้าแรก</td>
                    <td class="text-center">11 มิ.ย. 2026</td>
                    <td class="text-center"><span class="badge bg-success w-70 py-2">ตรวจแล้ว (10/10)</span></td>
                </tr>
                <tr>
                    <td class="text-center fw-bold">2</td>
                    <td><span class="text-primary fw-semibold">Blade Layout Engine</span></td>
                    <td>ออกแบบเว็บแอปพลิเคชัน 3 หน้า โดยแบ่งสัดส่วนโครงสร้างโดยใช้ Master Layout และโค้ดแต่ละหน้ามีความยาวตามกำหนด</td>
                    <td class="text-center">18 มิ.ย. 2026</td>
                    <td class="text-center"><span class="badge bg-warning text-dark w-70 py-2">รอดำเนินการ</span></td>
                </tr>
                <tr>
                    <td class="text-center fw-bold">3</td>
                    <td><span class="text-primary fw-semibold">Database Migration</span></td>
                    <td>(ล่วงหน้า) เขียนโค้ดโครงสร้างฐานข้อมูลสำหรับการจัดเก็บตารางผู้ใช้งานและตารางบทความลงสู่ระบบ</td>
                    <td class="text-center">25 มิ.ย. 2026</td>
                    <td class="text-center"><span class="badge bg-secondary w-70 py-2">ยังไม่เปิดรับ</span></td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="alert alert-info mt-4 border-0 shadow-sm" role="alert">
        <h5 class="alert-heading fw-bold">💡 ข้อควรระวังในการพัฒนาสัปดาห์นี้</h5>
        <ul class="mb-0 py-1">
            <li class="mb-1">ตรวจสอบให้แน่ใจว่าได้พิมพ์คำสั่งนำทาง (URL Links) ในเมนูนำทางด้านบนถูกต้องเพื่อไม่ให้เกิดข้อผิดพลาด 404</li>
            <li class="mb-1">เมื่อนำโค้ดไปรันในระบบจริง อย่าลืมจัดวางโครงสร้างโฟลเดอร์ให้ตรงตามที่เรียกใช้งานในสปอต <code>@.extends('layouts.master')</code></li>
            <li>ไฟล์ภาพจำลองผลลัพธ์ได้รับการขึ้นโครงตามกฎสถาปัตยกรรม UI ที่ถูกต้องเรียบร้อยแล้ว</li>
        </ul>
    </div>
</div>
@endsection