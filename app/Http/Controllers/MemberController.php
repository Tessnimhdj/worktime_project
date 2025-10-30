<?php

namespace App\Http\Controllers;

use App\Models\Attendances;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function create()
    {
        return view('members.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'phone' => 'required'
        ]);
        Member::create([
            'firstname' => $request->firstname,
            'lastname' => $request->lastname,
            'job_title' => $request->job_title,
            'phone' => $request->phone,
        ]);

        return 'hi';
    }

    public function searchByBarcode($barcode)
    {
        $member = Member::where('bar_code', $barcode)->first();

        return response()->json([
            'member' => $member,
        ]);
    }

    public function insertAttendance(Request $request)
    {
        $member = Member::findOrFail($request->id);
        $attendance = Attendances::where('member_id', $request->id)->latest()->first();

        if ($attendance == null) {
            Attendances::create([
                'check_in' => Carbon::parse($request->time),
                'check_out' => null,
                'member_id' => $request->id
            ]);
            $status = 'دخول';
        } else {
            if ($attendance->check_out == null) {
                $attendance->update([
                    'check_out' => Carbon::parse($request->time),
                ]);
                $status = 'خروج';
            } else {
                Attendances::create([
                    'check_in' => Carbon::parse($request->time),
                    'check_out' => null,
                    'member_id' => $request->id
                ]);
                $status = 'دخول';
            }
        }

        return response()->json([
            'message' => 'تم تسجيل ' . $status . ' بنجاح',
            'status' => $status,
            'member_id' => $member->id,
            'firstname' => $member->firstname,
            'lastname' => $member->lastname
        ], 200);
    }
}
