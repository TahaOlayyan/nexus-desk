<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use App\Notifications\TicketActivityNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    // 1. دالة عرض الداشبورد وجلب البيانات
    public function dashboard()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // حساب الإحصائيات
        $activeTicketsCount = $user->clientTickets()->whereIn('status', ['Open', 'In Progress', 'Escalated'])->count();
        $resolvedTicketsCount = $user->clientTickets()->where('status', 'Resolved')->count();
        $assetsCount = $user->company->assets()->count();

        // جلب التذاكر والأجهزة للشركة (مع تحميل الفني المسؤول بدون N+1 وحقول آمنة فقط)
        $tickets = $user->clientTickets()
            ->with([
                'asset:id,name,serial_number',
                'technician:id,name,email,avatar',
            ])
            ->latest()
            ->get();
        $assets = $user->company->assets;

        return view('client.dashboard', compact(
            'activeTicketsCount',
            'resolvedTicketsCount',
            'assetsCount',
            'tickets',
            'assets'
        ));
    }

    // 2. دالة تخزين التذكرة الجديدة القادمة من الـ Modal
    public function storeTicket(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // التحقق من المدخلات
        $request->validate([
            'category' => 'required|string',
            'asset_id' => [
                'required',
                Rule::exists('assets', 'id')->where(fn ($query) => $query->where('company_id', $user->company_id)),
            ],
            'priority' => 'required|in:P1,P2,P3',
            'description' => 'required|string|max:1000',
        ]);

        // إنشاء التذكرة وربطها بالداتابيس
        $ticket = Ticket::create([
            'company_id' => $user->company_id,
            'asset_id' => $request->asset_id,
            'client_id' => $user->id,
            'tech_id' => null,
            'category' => $request->category,
            'priority' => $request->priority,
            'status' => 'Open',
            'description' => $request->description,
            'sla_breached' => false,
        ]);

        if (Schema::hasTable('notifications')) {
            $ticketCode = 'TCK-' . str_pad((string) $ticket->id, 4, '0', STR_PAD_LEFT);
            $companyName = $user->company?->name ?? 'Client Branch';
            $admins = User::where('role', 'admin')->get();

            if ($admins->isNotEmpty()) {
                Notification::send($admins, new TicketActivityNotification(
                    ticketId: $ticket->id,
                    ticketCode: $ticketCode,
                    title: "New {$ticket->priority} Ticket Opened",
                    message: "{$companyName} submitted {$ticketCode} ({$ticket->category}): " . Str::limit($ticket->description, 65),
                    type: $ticket->priority === 'P1' ? 'danger' : 'info',
                    url: route('admin.dashboard'),
                ));
            }
        }

        return redirect()->route('client.dashboard')->with('success', 'Ticket created successfully!');
    }

    // صفحة أصول الشركة (الأجهزة)
    public function assets()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $assets = $user->company->assets()->latest()->get();

        return view('client.assets', compact('assets'));
    }

    // صفحة الإعدادات (الملف الشخصي)
    public function settings()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        return view('client.settings', compact('user'));
    }
    // دالة تحديث الباسوورد
    public function updatePassword(Request $request)
    {
        // 1. التحقق: لازم الباسوورد القديم يكون صح، والجديد لا يقل عن 8 أحرف ومطابق للتأكيد
        $request->validate([
            'current_password' => 'required|current_password',
            'password' => 'required|min:8|confirmed',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 2. تحديث الباسوورد وتشفيره
        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // 3. نرجعه لنفس الصفحة مع رسالة نجاح
        return back()->with('success', 'Password updated successfully!');
    }

    // دالة رفع الصورة الشخصية
    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // 2 ميجا كحد أقصى
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if ($request->hasFile('avatar')) {
            // حفظ الصورة في مجلد storage/app/public/avatars
            $path = $request->file('avatar')->store('avatars', 'public');

            $user->update([
                'avatar' => $path
            ]);
        }

        return back()->with('success', 'Profile photo updated successfully!');
    }
}
