<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'message' => ['nullable', 'string', 'max:2000'],
        ], [
            'name.required' => 'لطفاً نام و نام خانوادگی را کامل وارد کنید.',
            'name.min' => 'لطفاً نام و نام خانوادگی را کامل وارد کنید.',
            'phone.required' => 'لطفاً شماره تلفن را وارد کنید.',
        ]);

        $name = trim($data['name']);
        if (mb_strlen($name) < 3) {
            return response()->json([
                'message' => 'لطفاً نام و نام خانوادگی را کامل وارد کنید.',
                'errors' => ['name' => ['لطفاً نام و نام خانوادگی را کامل وارد کنید.']],
            ], 422);
        }

        $phone = en_num($data['phone']);
        $compact = preg_replace('/[\s\-()]/', '', $phone);
        if (! preg_match('/^(\+98|0)?9\d{9}$/', $compact) && ! preg_match('/^0\d{10}$/', $compact)) {
            return response()->json([
                'message' => 'شماره تلفن معتبر نیست؛ شماره موبایل را با ۰۹ شروع کنید.',
                'errors' => ['phone' => ['شماره تلفن معتبر نیست؛ شماره موبایل را با ۰۹ شروع کنید.']],
            ], 422);
        }

        ContactMessage::create([
            'name' => $name,
            'phone' => $data['phone'],
            'message' => $data['message'] ?? null,
            'ip' => $request->ip(),
        ]);

        return response()->json([
            'message' => $name.' عزیز، درخواست مشاوره‌ی شما ثبت شد. معماران ارشد رواق حداکثر ظرف ۲۴ ساعت کاری با شما تماس می‌گیرند.',
        ]);
    }
}
