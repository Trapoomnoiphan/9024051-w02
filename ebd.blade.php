@extends('layouts.master')

@section('title', 'ประวัติส่วนตัว - ข้อมูลนักศึกษา')
@section('nav-bio', 'active')

@section('content')
<div class="row">
    <div class="col-lg-4 text-center mb-4">
        <div class="card border-0 shadow-sm p-4 text-bg-light">
            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&q=80&w=200&h=200" class="rounded-circle mx-auto d-block img-thumbnail mb-3 shadow-sm" alt="Profile" style="width: 160px; height: 160px; object-fit: cover;">
            <h3 class="fw-bold mb-1">ณัฐพล แก้วมณี</h3>
            <p class="text-primary mb-3">นักพัฒนาเว็บฝึกหัด (Web Developer Trainee)</p>
            <p class="text-muted small">"การเรียนรู้ไม่มีที่สิ้นสุด เทคโนโลยีเปลี่ยนไปทุกวัน เราจึงต้องพัฒนาตัวเองตลอดเวลา"</p>
            <hr class="text-secondary">
            <div class="text-start px-2">
                <p class="mb-2"><strong>รหัสนักศึกษา:</strong> 6601234567</p>
                <p class="mb-2"><strong>อีเมล:</strong> nattapon.k@mail.com</p>
                <p class="mb-0"><strong>สาขา:</strong> เทคโนโลยีสารสนเทศ</p>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card border-0 shadow-sm p-4 mb-4">
            <h4 class="fw-bold text-dark border-bottom pb-2"><i class="text-warning">🎓</i> ประวัติการศึกษา</h4>
            <div class="mt-3">
                <h6 class="fw-bold mb-0">ระดับปริญญาตรี (กำลังศึกษา)</h6>
                <p class="text-muted small mb-1">คณะเทคโนโลยีสารสนเทศ | มหาวิทยาลัยเทคโนโลยีล้ำหน้า (2024 - ปัจจุบัน)</p>
                <p class="text-secondary">เน้นศึกษาการพัฒนาซอฟต์แวร์ การจัดการฐานข้อมูลเชิงสัมพันธ์ และระบบคลาวด์คอมพิวติ้ง</p>
            </div>
            <div class="mt-2">
                <h6 class="fw-bold mb-0">ระดับมัธยมศึกษาตอนปลาย</h6>
                <p class="text-muted small mb-1">โรงเรียนวิทยาศาสตร์ประจำจังหวัด (2021 - 2024)</p>
                <p class="text-secondary">แผนการเรียนวิทยาศาสตร์-คอมพิวเตอร์ ได้รับรางวัลโครงงานนวัตกรรมระดับภูมิภาค</p>
            </div>
        </div>

        <div class="card border-0 shadow-sm p-4">
            <h4 class="fw-bold text-dark border-bottom pb-2"><i class="text-success">💻</i> ทักษะความสามารถ (Skills)</h4>
            <div class="mt-3">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-semibold">HTML5 & CSS3 (Bootstrap)</span>
                        <span class="text-muted">85%</span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: 85%"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-semibold">PHP & Laravel MVC</span>
                        <span class="text-muted">70%</span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-primary" role="progressbar" style="width: 70%"></div>
                    </div>
                </div>
                <div class="mb-0">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="fw-semibold">JavaScript (ES6)</span>
                        <span class="text-muted">60%</span>
                    </div>
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-warning" role="progressbar" style="width: 60%"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection