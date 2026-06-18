@extends('layouts.master')

@section('title', 'หน้าหลัก - เว็บไซต์รายวิชา')
@section('nav-home', 'active')

@section('content')
<div class="row">
    <div class="col-12 mb-5">
        <div class="p-5 text-white bg-dark rounded-4 shadow">
            <h1 class="display-5 fw-bold text-warning">ยินดีต้อนรับเข้าสู่ระบบจัดการงาน</h1>
            <p class="col-md-10 fs-5 text-secondary">ระบบนี้สร้างขึ้นมาเพื่อฝึกฝนทักษะการแยกองค์ประกอบโครงสร้างหน้าเว็บ (Layout Template) ลดการเขียนโค้ดซ้ำซ้อน และเพิ่มความสามารถในการดูแลรักษาโค้ดระยะยาว</p>
            <hr class="my-4 border-secondary">
            <p class="text-light">เลือกกดเมนูด้านบนเพื่อสลับดูข้อมูลหน้าอื่น ๆ ที่เชื่อมโยงอยู่ภายใต้ Layout เดียวกัน</p>
            <a class="btn btn-warning fw-bold btn-lg" href="{{ url('/assignment') }}" type="button">ไปที่หน้าส่งงาน</a>
        </div>
    </div>

    <div class="col-md-8">
        <div class="card border-0 shadow-sm p-4 mb-4">
            <h3 class="fw-bold text-dark border-bottom pb-3 mb-3">บันทึกการเรียนรู้ (Learning Log)</h3>
            
            <div class="mb-4">
                <h5 class="text-primary fw-bold">บทเรียนเรื่อง Blade Template Inheritance</h5>
                <p class="text-muted small">บันทึกเมื่อ: 18 มิถุนายน 2026 | หมวดหมู่: Laravel Basics</p>
                <p>เราได้เรียนรู้วิธีการใช้คำสั่ง <code>@.extends</code>, <code>@.yield</code> และ <code>@.section</code> ในการกระจายเนื้อหา ช่วยให้สามารถควบคุมธีมและดีไซน์ทั้งหมดของทุกหน้าได้จากไฟล์ Master Layout เพียงไฟล์เดียว สะดวกและประหยัดเวลามากครับ</p>
            </div>

            <div>
                <h5 class="text-primary fw-bold">แผนการเรียนรู้ในสัปดาห์ที่ 3</h5>
                <p class="text-muted small">บันทึกเมื่อ: 15 มิถุนายน 2026 | หมวดหมู่: Upcoming</p>
                <p>ในสัปดาห์ถัดไปจะเริ่มเรียนเรื่อง Routing ขั้นสูง ร่วมกับการรับค่าจากฟอร์มและการจัดการข้อมูลผ่าน Controller เพื่อสร้างระบบที่สามารถโต้ตอบกับผู้ใช้งานได้อย่างสมบูรณ์แบบ</p>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-light border-0 p-4 shadow-sm mb-4">
            <h4 class="fw-bold text-secondary mb-3">เกี่ยวกับวิชานี้</h4>
            <p class="small text-muted">วิชาการพัฒนาเว็บแอปพลิเคชันยุคใหม่ มุ่งเน้นการใช้งานเทคโนโลยีฝั่งเซิร์ฟเวอร์ (Server-Side Rendering) ร่วมกับแนวคิด Component-Based Architecture</p>
        </div>
        
        <div class="card bg-warning-subtle border-0 p-4 shadow-sm">
            <h4 class="fw-bold text-warning-emphasis mb-3">แหล่งข้อมูลอ้างอิง</h4>
            <ul class="list-unstyled mb-0 small">
                <li class="mb-2"><a href="https://laravel.com/docs" class="text-dark" target="_blank">📄 Laravel Official Docs</a></li>
                <li class="mb-2"><a href="https://getbootstrap.com" class="text-dark" target="_blank">🎨 Bootstrap Stylesheet Guide</a></li>
                <li><a href="#" class="text-dark">📁 แหล่งดาวน์โหลดซอร์สโค้ดเพิ่มเติม</a></li>
            </ul>
        </div>
    </div>
</div>
@endsection