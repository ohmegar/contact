@extends('layouts.adminlte')

@section('title', '| ข้อมูลส่วนตัว')

@section('content')

    <!-- Style ปรับแต่งหน้าจัดการข้อมูลส่วนตัว โทนสีเขียว วศ. + บัตรประจำตัวดิจิทัลโทนสีน้ำเงิน -->
    <style>
        .profile-main-card {
            border: none;
            border-radius: 22px;
            box-shadow: 0 10px 30px rgba(6, 78, 59, 0.08);
            overflow: hidden;
            background: #ffffff;
        }

        .profile-card-header {
            background-color: #064e3b !important;
            color: #ffffff !important;
            padding: 18px 26px;
            border-bottom: 3px solid #10b981;
        }

        .profile-card-header .card-title {
            font-size: 1.15rem;
            font-weight: 600;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* ================= บัตรประจำตัวดิจิทัลโทนสีน้ำเงินสมจริง (คงโทนสีการ์ดเดิม) ================= */
        .profile-id-card-wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 28px;
        }

        .dss-digital-blue-card {
            width: 100%;
            max-width: 720px;
            background: linear-gradient(135deg, #071326 0%, #0f2952 45%, #1d4ed8 85%, #0284c7 100%);
            border-radius: 22px;
            padding: 24px 28px;
            color: #ffffff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 45px rgba(15, 23, 42, 0.35), inset 0 1px 1px rgba(255, 255, 255, 0.35);
            border: 1px solid rgba(125, 211, 252, 0.4);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .dss-digital-blue-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 25px 50px rgba(29, 78, 216, 0.4), inset 0 1px 1px rgba(255, 255, 255, 0.45);
        }

        /* กราฟิกเครื่องมือวิทยาศาสตร์โทนสีเดียว (ขาวโปร่งแสงบางๆ ไม่แย่งความเด่นข้อความ) */
        .dss-digital-blue-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='220' height='220' viewBox='0 0 220 220'%3E%3Cg fill='none' stroke='%23ffffff' stroke-opacity='0.07' stroke-width='1.4' stroke-linecap='round' stroke-linejoin='round'%3E%3C!-- Erlenmeyer Flask --%3E%3Cpath d='M38 22h16M42 22v14l-14 26a4 4 0 0 0 3.5 6h29a4 4 0 0 0 3.5-6L50 36V22'/%3E%3Cline x1='33' y1='52' x2='59' y2='52'/%3E%3C!-- Test Tubes --%3E%3Crect x='145' y='20' width='10' height='36' rx='5' transform='rotate(15 150 38)'/%3E%3Cline x1='141' y1='22' x2='155' y2='26'/%3E%3Cline x1='143' y1='40' x2='153' y2='43'/%3E%3C!-- Microscope --%3E%3Cpath d='M155 125l12-12 8 8-12 12z'/%3E%3Cpath d='M165 131c10 6 12 20 2 28h-24'/%3E%3Cline x1='138' y1='164' x2='176' y2='164'/%3E%3Cline x1='146' y1='146' x2='160' y2='146'/%3E%3C!-- Atom --%3E%3Cellipse cx='55' cy='148' rx='22' ry='8' transform='rotate(-30 55 148)'/%3E%3Cellipse cx='55' cy='148' rx='22' ry='8' transform='rotate(30 55 148)'/%3E%3Cellipse cx='55' cy='148' rx='22' ry='8' transform='rotate(90 55 148)'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 220px 220px;
            pointer-events: none;
        }

        /* แสงสะท้อนวงกลมไซเบอร์มุมขวาบน */
        .dss-digital-blue-card::after {
            content: '';
            position: absolute;
            top: -70px;
            right: -60px;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(56, 189, 248, 0.32) 0%, rgba(56, 189, 248, 0) 70%);
            pointer-events: none;
        }

        /* แถบโฮโลแกรมเรืองแสงด้านบนสุดของบัตร */
        .id-card-holo-stripe {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #38bdf8, #818cf8, #2dd4bf, #38bdf8);
        }

        /* ส่วนหัวบัตร: โลโก้กรม + ชื่อหน่วยงาน */
        .id-card-org-header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 16px;
            position: relative;
            z-index: 2;
        }

        .id-card-logo-box {
            width: 64px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .id-card-logo-box img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 3px 8px rgba(0, 0, 0, 0.35));
        }

        .id-card-org-th {
            font-size: 1.08rem;
            font-weight: 700;
            letter-spacing: 0.3px;
            color: #ffffff;
            line-height: 1.25;
        }

        .id-card-org-en {
            font-size: 0.76rem;
            font-weight: 500;
            color: #7dd3fc;
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }

        .id-card-digital-badge {
            background: rgba(14, 165, 233, 0.22);
            border: 1px solid rgba(125, 211, 252, 0.45);
            color: #e0f2fe;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.9px;
            padding: 4px 12px;
            border-radius: 50px;
            backdrop-filter: blur(4px);
        }

        /* โครงสร้างหลักในบัตร: ซ้ายข้อมูล / ขวารูปภาพ */
        .id-card-body-grid {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 22px;
            position: relative;
            z-index: 2;
        }

        .id-card-left-info {
            flex: 1 1 auto;
            min-width: 0;
        }

        /* ชิปสมาร์ทการ์ด + รหัสพนักงาน */
        .id-card-chip-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 10px;
        }

        .smart-card-chip {
            width: 42px;
            height: 30px;
            border-radius: 6px;
            background: linear-gradient(135deg, #fef08a 0%, #eab308 50%, #ca8a04 100%);
            border: 1px solid rgba(255, 255, 255, 0.55);
            position: relative;
            box-shadow: inset 0 1px 2px rgba(255, 255, 255, 0.7), 0 3px 8px rgba(0, 0, 0, 0.28);
            flex-shrink: 0;
        }

        .smart-card-chip::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            height: 1px;
            background: rgba(113, 63, 18, 0.4);
        }

        .smart-card-chip::after {
            content: '';
            position: absolute;
            left: 50%;
            top: 0;
            bottom: 0;
            width: 1px;
            background: rgba(113, 63, 18, 0.4);
        }

        .id-card-emp-code {
            font-family: 'Courier New', Courier, monospace;
            font-size: 0.88rem;
            font-weight: 700;
            letter-spacing: 1.5px;
            color: #fef08a;
            background: rgba(7, 19, 38, 0.45);
            padding: 3px 11px;
            border-radius: 6px;
            border: 1px solid rgba(254, 240, 138, 0.3);
        }

        .id-card-fullname-th {
            font-size: 1.28rem;
            font-weight: 700;
            color: #ffffff;
            line-height: 1.3;
            margin-bottom: 2px;
            text-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
        }

        .id-card-fullname-en {
            font-size: 0.86rem;
            font-weight: 500;
            color: #7dd3fc;
            letter-spacing: 0.4px;
            margin-bottom: 10px;
        }

        .id-card-position {
            font-size: 0.92rem;
            font-weight: 600;
            color: #f0f9ff;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 7px;
        }

        .id-card-division {
            font-size: 0.83rem;
            color: #bae6fd;
            line-height: 1.45;
        }

        /* ฝั่งขวา: กรอบรูปโปรไฟล์ทรงบัตรพนักงาน */
        .id-card-right-photo {
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .id-card-photo-frame {
            width: 114px;
            height: 142px;
            border-radius: 14px;
            padding: 4px;
            background: linear-gradient(180deg, #ffffff 0%, #7dd3fc 100%);
            box-shadow: 0 12px 26px rgba(0, 0, 0, 0.35);
        }

        .id-card-photo-frame img {
            width: 100% !important;
            height: 100% !important;
            object-fit: cover !important;
            object-position: center 15% !important;
            border-radius: 10px;
            background-color: #f8fafc;
            display: block;
        }

        .id-card-type-pill {
            margin-top: 8px;
            font-size: 0.72rem;
            font-weight: 700;
            color: #0f172a;
            background: linear-gradient(135deg, #bae6fd 0%, #38bdf8 100%);
            padding: 3px 12px;
            border-radius: 50px;
            white-space: nowrap;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.25);
        }

        /* แถบข้อมูลการติดต่อครบถ้วนด้านล่างของบัตรดิจิทัล */
        .id-card-contact-strip {
            margin-top: 18px;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px 16px;
            position: relative;
            z-index: 2;
        }

        .id-contact-item {
            background: rgba(7, 19, 38, 0.35);
            border: 1px solid rgba(125, 211, 252, 0.18);
            border-radius: 10px;
            padding: 7px 12px;
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 0.82rem;
            color: #e0f2fe;
            min-width: 0;
        }

        .id-contact-item i {
            color: #38bdf8;
            width: 15px;
            text-align: center;
            flex-shrink: 0;
        }

        .id-contact-item span {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* แถบแนะนำเปลี่ยนรูปที่ e-Office (โทนสีเขียวเดิม) */
        .eoffice-hint-bar {
            background-color: #ffffff;
            border: 1px solid #bbf7d0;
            border-left: 4px solid #059669;
            border-radius: 12px;
            padding: 10px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
        }

        @media (max-width: 576px) {
            .dss-digital-blue-card {
                padding: 20px 18px;
            }

            .id-card-body-grid {
                flex-direction: column-reverse;
                text-align: center;
            }

            .id-card-chip-row,
            .id-card-position {
                justify-content: center;
            }

            .id-card-contact-strip {
                grid-template-columns: 1fr;
            }
        }

        /* ================= กล่องแบ่งส่วนที่ 1 และ ส่วนที่ 2 (โทนสีเขียวเหมือนเดิม) ================= */
        .form-section-box {
            border-radius: 18px;
            padding: 24px;
            margin-bottom: 24px;
        }

        .section-readonly-box {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
        }

        .section-editable-box {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
        }

        .section-banner-readonly {
            background-color: #334155;
            color: #ffffff;
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 20px;
            border-left: 5px solid #94a3b8;
        }

        .section-banner-editable {
            background-color: #064e3b;
            color: #ffffff;
            border-radius: 12px;
            padding: 14px 18px;
            margin-bottom: 20px;
            border-left: 5px solid #34d399;
        }

        .profile-label {
            font-size: 0.88rem;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }

        .input-readonly-modern {
            background-color: #e2e8f0 !important;
            border: 1px solid #cbd5e1 !important;
            color: #475569 !important;
            font-weight: 500;
            border-radius: 10px !important;
            height: 42px;
            cursor: not-allowed;
        }

        .input-editable-modern {
            background-color: #ffffff !important;
            border: 1.5px solid #a7f3d0 !important;
            color: #0f172a !important;
            border-radius: 10px !important;
            height: 42px;
            transition: all 0.2s ease;
        }

        .input-editable-modern:focus {
            border-color: #059669 !important;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, 0.15) !important;
        }

        .profile-card-footer {
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 18px 26px;
        }

        .btn-save-emerald {
            background-color: #059669;
            border-color: #059669;
            color: #ffffff;
            border-radius: 50px;
            padding: 10px 30px;
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(5, 150, 105, 0.3);
            transition: all 0.25s ease;
        }

        .btn-save-emerald:hover {
            background-color: #064e3b;
            border-color: #064e3b;
            color: #ffffff;
            transform: translateY(-1px);
        }

        .btn-back-pill {
            border-radius: 50px;
            padding: 10px 24px;
            font-weight: 500;
        }

        /* เอฟเฟกต์แสงสะท้อนวิ่งเฉียงบนบัตรดิจิทัล */
        .id-card-sheen {
            position: absolute;
            top: -50%;
            left: -120%;
            width: 65%;
            height: 200%;
            background: linear-gradient(115deg,
                    rgba(255, 255, 255, 0) 0%,
                    rgba(255, 255, 255, 0.04) 38%,
                    rgba(186, 230, 253, 0.22) 50%,
                    rgba(255, 255, 255, 0.04) 62%,
                    rgba(255, 255, 255, 0) 100%);
            transform: rotate(22deg);
            pointer-events: none;
            z-index: 3;
            animation: dssCardDiagonalSweep 5.5s ease-in-out infinite;
        }

        @keyframes dssCardDiagonalSweep {
            0% {
                left: -120%;
            }

            45% {
                left: 165%;
            }

            100% {
                left: 165%;
            }
        }
    </style>

    <div class="card profile-main-card">
        <div class="card-header profile-card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">
                <span class="badge badge-light text-success p-2 rounded-circle">
                    <i class="fas fa-address-card"></i>
                </span>
                <span>จัดการข้อมูลส่วนตัว</span>
            </h3>
            <div class="card-tools ml-auto">
                <span class="badge badge-pill px-3 py-1"
                    style="background: rgba(110, 231, 183, 0.18); color: #6ee7b7; border: 1px solid rgba(110, 231, 183, 0.35);">
                    <i class="fas fa-user-check mr-1"></i> DSS Profile
                </span>
            </div>
        </div>
        <!-- /.card-header -->

        <form action="{{ route('editinfo') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="card-body p-3 p-md-4">
                @foreach ($datas as $data)
                    <div class="row">
                        <div class="col-12">

                            {{-- บัตรประจำตัวดิจิทัลโทนสีน้ำเงินสมจริง --}}
                            <div class="profile-id-card-wrapper">
                                <div class="dss-digital-blue-card">
                                    <div class="id-card-holo-stripe"></div>
                                    <div class="id-card-sheen"></div>

                                    {{-- ส่วนหัวบัตร: โลโก้กรม + ชื่อหน่วยงาน --}}
                                    <div class="id-card-org-header">
                                        <div class="id-card-logo-box">
                                            <img src="{{ asset('images/logo.png') }}"
                                                onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';"
                                                alt="DSS Logo">
                                            <i class="fas fa-university text-info fa-2x" style="display: none;"></i>
                                        </div>
                                        <div>
                                            <div class="id-card-org-th">กรมวิทยาศาสตร์บริการ (วศ.)</div>
                                            <div class="id-card-org-en">Department of Science Service (DSS)</div>
                                        </div>
                                        <div class="ml-auto d-none d-sm-block text-right">
                                            <span class="id-card-digital-badge">
                                                <i class="fas fa-id-badge mr-1 text-info"></i> DIGITAL ID CARD
                                            </span>
                                        </div>
                                    </div>

                                    {{-- เนื้อหาบัตร: ซ้ายข้อมูล / ขวารูปภาพ --}}
                                    <div class="id-card-body-grid">
                                        {{-- ฝั่งซ้าย: ชิป + รหัสพนักงาน + ชื่อ + ตำแหน่ง + สังกัด --}}
                                        <div class="id-card-left-info">
                                            <div class="id-card-chip-row">
                                                <div class="smart-card-chip" title="DSS Smart Identity"></div>
                                                <span class="id-card-emp-code">Emp. ID : {{ $data->emp_id }}</span>
                                            </div>

                                            <div class="id-card-fullname-th">
                                                {{ $data->pfix_name }}{{ $data->emp_name }}
                                            </div>

                                            @if (!empty($data->english_name))
                                                <div class="id-card-fullname-en">
                                                    {{ $data->pfix_name_e }} {{ $data->english_name }}
                                                </div>
                                            @endif

                                            <div class="id-card-position">
                                                <i class="fas fa-briefcase text-warning"></i>
                                                <span>{{ $data->position_view }}</span>
                                            </div>

                                            <div class="id-card-division">
                                                <i class="fas fa-sitemap mr-1 text-info"></i>
                                                {{ $data->division }}
                                                @if (!empty($data->sub_division))
                                                    <br><span class="ml-3" style="color: #7dd3fc;">•
                                                        {{ $data->sub_division }}</span>
                                                @endif
                                            </div>
                                        </div>

                                        {{-- ฝั่งขวา: รูปถ่ายโปรไฟล์ --}}
                                        <div class="id-card-right-photo">
                                            <div class="id-card-photo-frame">
                                                @php
                                                    $rawImage = trim((string) ($data->image ?? ''));
                                                    $hasValidImage =
                                                        $rawImage !== '' &&
                                                        strtolower($rawImage) !== 'null' &&
                                                        $rawImage !== 'nophoto.png';
                                                    $defaultAvatar = asset('style-index/images/nophoto.png');
                                                    $profileUrl = $hasValidImage
                                                        ? Storage::disk('nfs')->url(
                                                            'images/profile/' . basename($rawImage),
                                                        )
                                                        : $defaultAvatar;
                                                @endphp

                                                <img src="{{ $profileUrl }}"
                                                    @if ($hasValidImage) onerror="this.onerror=null;this.src='{{ $defaultAvatar }}';" @endif
                                                    class="img-dss" alt="User Image">
                                            </div>
                                            @if (!empty($data->emp_type_name))
                                                <span class="id-card-type-pill">{{ $data->emp_type_name }}</span>
                                            @endif
                                        </div>

                                        {{-- ฝั่งขวา: รูปถ่ายโปรไฟล์ --}}
                                        {{-- <div class="id-card-right-photo">
                                            <div class="id-card-photo-frame">
                                                @if (!empty($data->image))
                                                    <img src="{{ 'http://hr-expertise.dss.local/storage/images/profile/' . $data->image }}"
                                                        onerror="this.onerror=null;this.src='{{ asset('style-index/images/nophoto.png') }}';"
                                                        class="img-dss" alt="User Image">
                                                @else
                                                    <img src="{{ asset('style-index/images/nophoto.png') }}"
                                                        class="img-dss" alt="No Photo">
                                                @endif
                                            </div>
                                            @if (!empty($data->emp_type_name))
                                                <span class="id-card-type-pill">{{ $data->emp_type_name }}</span>
                                            @endif
                                        </div> --}}
                                    </div>

                                    {{-- แถบข้อมูลการติดต่อครบถ้วนบนบัตรดิจิทัล --}}
                                    <div class="id-card-contact-strip">
                                        <div class="id-contact-item"
                                            title="เบอร์โทรศัพท์: {{ $data->dss_phone ?? '-' }}">
                                            <i class="fas fa-phone-alt"></i>
                                            <span><strong>โทร:</strong>
                                                {{ !empty($data->dss_phone) ? $data->dss_phone : '-' }}</span>
                                        </div>

                                        <div class="id-contact-item" title="โทรสาร (Fax): {{ $data->dss_fax ?? '-' }}">
                                            <i class="fas fa-fax"></i>
                                            <span><strong>Fax:</strong>
                                                {{ !empty($data->dss_fax) ? $data->dss_fax : '-' }}</span>
                                        </div>

                                        <div class="id-contact-item" title="อีเมลกรม: {{ $data->dss_mail ?? '-' }}">
                                            <i class="fas fa-envelope"></i>
                                            <span><strong>อีเมล:</strong>
                                                {{ !empty($data->dss_mail) ? $data->dss_mail : '-' }}</span>
                                        </div>

                                        <div class="id-contact-item"
                                            title="สถานที่ปฏิบัติงาน: {{ $data->dss_location ?? '-' }}">
                                            <i class="fas fa-map-marker-alt text-warning"></i>
                                            <span><strong>สถานที่:</strong>
                                                {{ !empty($data->dss_location) ? $data->dss_location : '-' }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- ส่วนที่ 1: บค.สล. (ข้อมูลอ้างอิง แก้ไขไม่ได้) --}}
                            <div class="form-section-box section-readonly-box">
                                <div class="section-banner-readonly">
                                    <h6 class="font-weight-bold mb-1">
                                        <i class="fas fa-lock mr-1 text-warning"></i> ส่วนที่ 1 บค.สล.
                                        (เป็นผู้รับผิดชอบข้อมูล)
                                    </h6>
                                    <p class="small mb-0 text-white-50">ท่านไม่สามารถแก้ไขข้อมูลในส่วนนี้ได้ด้วยตนเอง
                                        โปรดติดต่อผู้รับผิดชอบข้อมูลหากพบข้อผิดพลาด</p>
                                </div>

                                <div class="row">
                                    <div class="form-group col-md-3 col-sm-6">
                                        <label class="profile-label" for="emp_id_view">Emp. ID</label>
                                        <input type="text" class="form-control input-readonly-modern" id="emp_id_view"
                                            value="{{ $data->emp_id }}" disabled>
                                    </div>

                                    <div class="form-group col-md-3 col-sm-6">
                                        <label class="profile-label" for="pfix_name">คำนำหน้า : (ภาษาไทย)</label>
                                        <input type="text" class="form-control input-readonly-modern" id="pfix_name"
                                            value="{{ $data->pfix_name }}" disabled>
                                    </div>

                                    <div class="form-group col-md-6 col-sm-12">
                                        <label class="profile-label" for="emp_name">ชื่อ-นามสกุล : (ภาษาไทย)</label>
                                        <input type="text" class="form-control input-readonly-modern" id="emp_name"
                                            value="{{ $data->emp_name }}" disabled>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="form-group col-md-3 col-sm-6">
                                        <label class="profile-label" for="pfix_name_e">คำนำหน้า : (ภาษาอังกฤษ)</label>
                                        <input type="text" class="form-control input-readonly-modern" id="pfix_name_e"
                                            value="{{ $data->pfix_name_e }}" disabled>
                                    </div>

                                    <div class="form-group col-md-9 col-sm-6">
                                        <label class="profile-label" for="english_name">ชื่อ-นามสกุล :
                                            (ภาษาอังกฤษ)</label>
                                        <input type="text" class="form-control input-readonly-modern"
                                            id="english_name" value="{{ $data->english_name }}" disabled>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label class="profile-label" for="position_view">ตำแหน่ง :</label>
                                        <input type="text" class="form-control input-readonly-modern"
                                            id="position_view" value="{{ $data->position_view }}" disabled>
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label class="profile-label" for="emp_type_name">สถานะ :</label>
                                        <input type="text" class="form-control input-readonly-modern"
                                            id="emp_type_name" value="{{ $data->emp_type_name }}" disabled>
                                    </div>
                                </div>

                                <div class="row mb-0">
                                    <div class="form-group col-md-6 mb-md-0">
                                        <label class="profile-label" for="division">กอง/สำนัก :</label>
                                        <input type="text" class="form-control input-readonly-modern" id="division"
                                            value="{{ $data->division }}" disabled>
                                    </div>

                                    <div class="form-group col-md-6 mb-0">
                                        <label class="profile-label" for="sub_division">กลุ่ม :</label>
                                        <input type="text" class="form-control input-readonly-modern"
                                            id="sub_division" value="{{ $data->sub_division }}" disabled>
                                    </div>
                                </div>
                            </div>

                            {{-- ส่วนที่ 2: แก้ไขได้เอง --}}
                            <div class="form-section-box section-editable-box mb-0">
                                <div class="section-banner-editable">
                                    <h6 class="font-weight-bold mb-1">
                                        <i class="fas fa-user-edit mr-1 text-warning"></i> ส่วนที่ 2 ข้อมูลติดต่อภายใน
                                    </h6>
                                    <p class="small mb-0" style="color: #a7f3d0;">
                                        ท่านสามารถปรับปรุงแก้ไขข้อมูลในส่วนนี้ได้ด้วยตนเอง</p>
                                </div>

                                {{-- แถบแนะนำการแก้ไขรูปภาพที่ระบบ e-Office DSS --}}
                                <div class="eoffice-hint-bar shadow-sm">
                                    <span class="text-muted small">
                                        <i class="fas fa-info-circle text-success mr-1"></i>
                                        สามารถแก้ไขรูปภาพโปรไฟล์ได้ที่ระบบ <strong>e-Office DSS</strong>
                                    </span>
                                    <a href="https://e-office.dss.go.th/person/profile/profile" target="_blank"
                                        rel="noopener noreferrer"
                                        class="btn btn-outline-success btn-xs rounded-pill px-3 py-1 font-weight-bold">
                                        <i class="fas fa-external-link-alt mr-1"></i> ไปที่ระบบ e-Office DSS
                                    </a>
                                </div>

                                <div class="row">
                                    <div class="form-group col-md-4">
                                        <label class="profile-label" for="dss_phone">
                                            <i class="fas fa-phone-alt text-success mr-1"></i> เบอร์โทร : <span
                                                class="text-muted font-weight-normal">(ตัวอย่าง 0 2201 1234, 1235)</span>
                                        </label>
                                        <input type="text" class="form-control input-editable-modern" name="dss_phone"
                                            id="dss_phone" placeholder="ตัวอย่าง 0 2201 1234"
                                            value="{{ old('dss_phone', $data->dss_phone) }}">
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label class="profile-label" for="dss_fax">
                                            <i class="fas fa-fax text-success mr-1"></i> Fax. : <span
                                                class="text-muted font-weight-normal">(ตัวอย่าง 0 2201 1234)</span>
                                        </label>
                                        <input type="text" class="form-control input-editable-modern" name="dss_fax"
                                            id="dss_fax" placeholder="ตัวอย่าง 0 2201 1234"
                                            value="{{ old('dss_fax', $data->dss_fax) }}">
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label class="profile-label" for="dss_mail">
                                            <i class="fas fa-envelope text-success mr-1"></i> อีเมลกรม : <span
                                                class="text-muted font-weight-normal">(ตัวอย่าง abc@dss.go.th)</span>
                                        </label>
                                        <input type="email" class="form-control input-editable-modern" name="dss_mail"
                                            id="dss_mail" placeholder="ตัวอย่าง abc@dss.go.th"
                                            value="{{ old('dss_mail', $data->dss_mail) }}">
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="form-group col-12">
                                        <label class="profile-label" for="dss_location">
                                            <i class="fas fa-building text-success mr-1"></i> สถานที่ปฏิบัติงานใน วศ. :
                                            <span class="text-muted font-weight-normal">(ตัวอย่าง ห้อง ชั้น อาคาร)</span>
                                        </label>
                                        <input type="text" class="form-control input-editable-modern"
                                            name="dss_location" id="dss_location" placeholder="ตัวอย่าง ห้อง ชั้น อาคาร"
                                            value="{{ old('dss_location', $data->dss_location) }}">
                                    </div>
                                </div>

                                <div class="row mb-0">
                                    <div class="form-group col-12 mb-0">
                                        <label class="profile-label" for="line_token">
                                            <i class="fab fa-line text-success mr-1"></i> LINE Token : <span
                                                class="text-muted font-weight-normal">(เพื่อใช้ในระบบงาน วศ.)</span>
                                        </label>
                                        <input type="text" class="form-control input-editable-modern"
                                            name="line_token" id="line_token"
                                            placeholder="กรุณานำ Line Token มากรอก (ถ้าหากมี)"
                                            value="{{ old('line_token', $data->line_token) }}">
                                    </div>
                                </div>
                            </div>

                            {{-- ข้อมูลซ่อนสำหรับส่ง Controller --}}
                            <input type="hidden" name="emp_id" value="{{ $data->emp_id }}">
                            <input type="hidden" name="oldImage" value="{{ $data->image }}">

                        </div>
                    </div>
                @endforeach
            </div>

            <!-- /.card-body -->
            <div class="card-footer profile-card-footer d-flex justify-content-center align-items-center flex-wrap"
                style="gap: 15px;">
                <a href="{{ url('/backend') }}" class="btn btn-outline-secondary btn-back-pill">
                    <i class="fas fa-home mr-1"></i> กลับหน้าหลัก
                </a>
                <button type="submit" class="btn btn-save-emerald">
                    <i class="fas fa-save mr-1"></i> ยืนยันการแก้ไข
                </button>
            </div>
        </form>
    </div>
    <!-- /.card -->

@endsection

@section('scripts')
    <script src="{{ asset('js/backend-dss.js') }}"></script>
@endsection
