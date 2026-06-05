@extends('layouts.admin-layout')

@section('title', 'إدارة المعاملات')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-900">إدارة المعاملات</h1>
            <p class="text-sm text-slate-600">متابعة وتapproval المعاملات على المنصة.</p>
        </div>
    </div>

    <!-- Stats -->
    <section class="grid gap-4 sm:grid-cols-5">
        <div class="bg-white rounded-xl p-4 shadow-sm ring-1 ring-slate-900/5">
            <div class="text-xs text-slate-500">الإجمالي</div>
            <div class="text-lg font-black text-slate-900">0</div>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm ring-1 ring-slate-900/5">
            <div class="text-xs text-slate-500">قيد الانتظار</div>
            <div class="text-lg font-black text-amber-600">0</div>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm ring-1 ring-slate-900/5">
            <div class="text-xs text-slate-500">معتمدة</div>
            <div class="text-lg font-black text-indigo-600">0</div>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm ring-1 ring-slate-900/5">
            <div class="text-xs text-slate-500">مكتملة</div>
            <div class="text-lg font-black text-emerald-600">0</div>
        </div>
        <div class="bg-white rounded-xl p-4 shadow-sm ring-1 ring-slate-900/5">
            <div class="text-xs text-slate-500">مرفوضة</div>
            <div class="text-lg font-black text-rose-600">0</div>
        </div>
    </section>

    <!-- Transactions Table -->
    <section class="bg-white rounded-2xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
        <div class="p-4 border-b border-slate-100 flex flex-wrap gap-2">
            <span class="px-3 py-2 rounded-lg text-sm font-bold bg-slate-900 text-white">الكل</span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1100px]">
                <thead class="bg-slate-50">
                    <tr>
                        <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">المرجع</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">المرسل</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">المستفيد</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">المبلغ</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">الحالة</th>
                        <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <tr>
                        <td colspan="6" class="px-6 py-10 text-center text-slate-500">لا توجد معاملات.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
