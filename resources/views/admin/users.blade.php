@extends('layouts.admin-layout')

@section('title', 'إدارة المستخدمين')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-900">إدارة المستخدمين</h1>
            <p class="text-sm text-slate-600">إدارة وتعديل بيانات المستخدمين على المنصة.</p>
        </div>
    </div>

    <!-- Users Table -->
    <section class="bg-white rounded-2xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
        <div class="bg-slate-50 border-b border-slate-100 px-6 py-4 flex items-center justify-between">
            <h3 class="text-lg font-bold text-slate-900">قائمة المستخدمين</h3>
            <span class="text-sm text-slate-500">— مستخدم</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1200px]">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">الاسم</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">البريد</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">الهاتف</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">المدينة</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">الرصيد</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">التقييم</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">KYC</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">تحديث</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td colspan="8" class="px-6 py-10 text-center text-slate-500">لا يوجد مستخدمون.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
