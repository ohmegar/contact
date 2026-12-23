<?php

namespace App\Http\Controllers;

use App\Models\P_EMP_ALL;
use App\Models\Glb_Organization;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Yajra\DataTables\Facades\DataTables;

class FrontendController extends Controller
{

    public function index()
    {
        //นับจำนวนบุคลากรแต่ละประเภท 1 ข้าราช 2 ลูกจ้างประจำ 3 จ้างเหมา A พนักงานราชการ
        $p1acount = P_EMP_ALL::where('EMP_TYPE', '1')->get();
        $p1 = $p1acount->count();
        $p2acount = P_EMP_ALL::where('EMP_TYPE', '2')->get();
        $p2 = $p2acount->count();
        $p3acount = P_EMP_ALL::where('EMP_TYPE', '3')->get();
        $p3 = $p3acount->count();
        $p4acount = P_EMP_ALL::where('EMP_TYPE', 'A')->get();
        $p4 = $p4acount->count();

        $pall = $p1 + $p2 + $p3 + $p4;

        return view('frontend.index', [
            'p1' => $p1,
            'p2' => $p2,
            'p3' => $p3,
            'p4' => $p4,
            'pall' => $pall,
        ]);
    }


    public function getDataSn(Request $request)
    {
        $data = P_EMP_ALL::with('ceoFlg') // เพิ่ม eager loading ป้องกัน N+1 query เวลาเรียก $data->ceoFlg
            ->select(
                'emp_id',
                'pfix_name',
                'emp_name',
                'pfix_name_e',
                'english_name',
                'image',
                'division',
                'sub_division',
                'position_view',
                'emp_type_name',
                'dss_phone',
                'dss_fax',
                'dss_mail',
                'dss_location',
                'show_order',
                'ceo_flg'
            );

        return datatables::eloquent($data)
            ->filter(function ($query) use ($request) {
                if ($request->filled('emp_name')) {
                    $query->where('emp_name', 'like', "%{$request->emp_name}%");
                }
            })
            ->order(function ($query) {
                $query->orderByRaw("
                    CASE
                        WHEN position_view = 'นักบริหาร' THEN 1
                        WHEN position_view = 'นักบริหารต้น' THEN 2
                        ELSE 3
                    END ASC
                ")
                    ->orderBy('division', 'DESC')
                    ->orderBy('sub_division', 'DESC')
                    ->orderBy('ceo_flg', 'DESC')
                    ->orderBy('show_order', 'ASC')
                    ->orderBy('emp_type_name', 'ASC');
            })
            ->addColumn('ceo_position', function ($data) {
                // ใช้ null-safe operator (?->) ป้องกัน Error หากรายการใดไม่มีความสัมพันธ์ใน ceoFlg
                return $data->ceoFlg?->rv_meaning ?? 'อื่นๆ';
            })
            ->make(true);
    }


    // public function getDataSn(Request $request)
    // {
    //     $data = P_EMP_ALL::select('emp_id', 'pfix_name', 'emp_name', 'pfix_name_e', 'english_name', 'image', 'division', 'sub_division', 'position_view', 'emp_type_name', 'dss_phone', 'dss_fax', 'dss_mail', 'dss_location', 'show_order', 'ceo_flg');
    //     // ->orderBy('show_order');
    //     // dd($data);
    //     // dd($request->searchName);

    //     return datatables::eloquent($data)

    //         ->filter(function ($query) use ($request) {
    //             if ($request->has('emp_name')) {
    //                 $query->where('emp_name', 'like', "%{$request->emp_name}%");
    //             }
    //         })

    //         ->addColumn('ceo_position', function ($data) {
    //             return $data->ceoFlg->rv_meaning;
    //         })

    //         ->make(true);
    // }




    public function sn()
    {
        return view('frontend.sn');
    }


    public function getDataSt(Request $request)
    {
        $data = P_EMP_ALL::with('ceoFlg')
            ->select(
                'emp_id',
                'pfix_name',
                'emp_name',
                'pfix_name_e',
                'english_name',
                'image',
                'division',
                'sub_division',
                'position_view',
                'emp_type_name',
                'dss_phone',
                'dss_fax',
                'dss_mail',
                'dss_location',
                'show_order',
                'ceo_flg'
            );

        return datatables::eloquent($data)
            ->filter(function ($query) use ($request) {
                if ($request->filled('dss_phone')) {
                    $query->where('dss_phone', 'like', "%{$request->dss_phone}%");
                }
            })
            ->order(function ($query) {
                $query->orderByRaw("
                    CASE
                        WHEN position_view = 'นักบริหาร' THEN 1
                        WHEN position_view = 'นักบริหารต้น' THEN 2
                        ELSE 3
                    END ASC
                ")
                    ->orderBy('division', 'DESC')
                    ->orderBy('sub_division', 'DESC')
                    ->orderBy('ceo_flg', 'DESC')
                    ->orderBy('show_order', 'ASC')
                    ->orderBy('emp_type_name', 'ASC');
            })
            ->addColumn('ceo_position', function ($data) {
                return $data->ceoFlg?->rv_meaning ?? 'อื่นๆ';
            })
            ->make(true);
    }



    // public function getDataSt(Request $request)
    // {
    //     $data = P_EMP_ALL::select('emp_id', 'pfix_name', 'emp_name', 'pfix_name_e', 'english_name', 'image', 'division', 'sub_division', 'position_view', 'emp_type_name', 'dss_phone', 'dss_fax', 'dss_mail', 'dss_location', 'show_order', 'ceo_flg');
    //     // ->orderBy('show_order');
    //     // dd($data);
    //     // dd($request->searchName);

    //     return datatables::eloquent($data)

    //         ->filter(function ($query) use ($request) {
    //             if ($request->has('dss_phone')) {
    //                 $query->where('dss_phone', 'like', "%{$request->dss_phone}%");
    //             }
    //         })

    //         ->addColumn('ceo_position', function ($data) {
    //             return $data->ceoFlg->rv_meaning;
    //         })

    //         ->make(true);
    // }


    public function st()
    {
        return view('frontend.st');
    }


    public function getDataSo(Request $request)
    {
        $data = P_EMP_ALL::with('ceoFlg')
            ->select(
                'emp_id',
                'pfix_name',
                'emp_name',
                'pfix_name_e',
                'english_name',
                'image',
                'division',
                'sub_division',
                'position_view',
                'emp_type_name',
                'dss_phone',
                'dss_fax',
                'dss_mail',
                'dss_location',
                'show_order',
                'ceo_flg'
            );

        return datatables::eloquent($data)
            ->filter(function ($query) use ($request) {
                // หากยังไม่มีค่า division ส่งเข้ามา ไม่ต้องดึงข้อมูลไปแสดง
                if (!$request->filled('division')) {
                    $query->whereRaw('1 = 0');
                    return;
                }

                $query->where('division', 'like', $request->division);
            })
            ->order(function ($query) {
                $query->orderByRaw("
                    CASE
                        WHEN position_view = 'นักบริหาร' THEN 1
                        WHEN position_view = 'นักบริหารต้น' THEN 2
                        ELSE 3
                    END ASC
                ")
                    ->orderBy('division', 'DESC')
                    ->orderBy('sub_division', 'DESC')
                    ->orderBy('ceo_flg', 'DESC')
                    ->orderBy('show_order', 'ASC')
                    ->orderBy('emp_type_name', 'ASC');
            })
            ->addColumn('ceo_position', function ($data) {
                return $data->ceoFlg?->rv_meaning ?? 'อื่นๆ';
            })
            ->make(true);
    }


    // public function getDataSo(Request $request)
    // {
    //     $data = P_EMP_ALL::select('emp_id', 'pfix_name', 'emp_name', 'pfix_name_e', 'english_name', 'image', 'division', 'sub_division', 'position_view', 'emp_type_name', 'dss_phone', 'dss_fax', 'dss_mail', 'dss_location', 'show_order', 'ceo_flg');
    //     // ->orderBy('ceo_position', 'asc');
    //     // dd($data);
    //     // ddd($request->division);

    //     return datatables::eloquent($data)

    //         ->filter(function ($query) use ($request) {
    //             if ($request->has('division')) {
    //                 $query->where('division', 'like', "$request->division");
    //             }
    //         })

    //         ->addColumn('ceo_position', function ($data) {
    //             return $data->ceoFlg->rv_meaning;
    //         })

    //         ->make(true);
    // }


    public function so()
    {
        $max = Glb_Organization::max('org_code');
        $prefix = substr(trim($max), 0, 2); // เพิ่ม trim() กันช่องว่างหน้า-หลัง

        // ลองเปิดบรรทัดล่างนี้เพื่อเช็กดูว่า $prefix ได้ "70" จริงไหม
        // dd($max, $prefix);

        $glborganization = Glb_Organization::where(function ($query) use ($prefix) {
            $query->where('org_code', 'like', $prefix . '001%')        // เปลี่ยนจาก ___00 เป็น % เพื่อตัดปัญหาเรื่องจำนวนหลัก/ช่องว่างท้ายรหัส
                ->orWhere('org_code', 'like', $prefix . '___00000%');
        })
            ->orderBy('org_code')
            ->get();

        // ลองเปิดบรรทัดล่างนี้เพื่อดูผลลัพธ์ที่ได้จาก Database จริงๆ ว่าติดที่ Controller หรือติดที่ไฟล์ Blade
        // dd($glborganization->pluck('org_name', 'org_code'));

        return view('frontend.so', [
            'glborganization' => $glborganization,
        ]);
    }


    // public function so()
    // {
    //     $max = Glb_Organization::max('org_code');
    //     $max_org_code = substr($max, 0, 2) . '_____000';

    //     $glborganization = Glb_Organization::where('org_code', 'like', $max_org_code)
    //         ->orderBy('org_code')
    //         ->get();

    //     return view('frontend.so', [
    //         'glborganization' => $glborganization,
    //     ]);
    // }
}
