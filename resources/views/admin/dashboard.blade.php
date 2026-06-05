@extends('layouts.admin-layout')

@section('title', 'لوحة الإدارة')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-black text-slate-900">لوحة الإدارة</h1>
            <p class="text-sm text-slate-600">مركز تحكم احترافي لمتابعة النشاط المالي على المنصة.</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-4">
        <div class="bg-white rounded-2xl p-5 shadow-sm ring-1 ring-slate-900/5">
            <div class="text-sm text-slate-600">إجمالي المعاملات</div>
            <div class="mt-2 text-2xl font-extrabold text-slate-900">0</div>
            <div class="mt-2 text-xs text-emerald-700">+8.4% هذا الأسبوع</div>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm ring-1 ring-slate-900/5">
            <div class="text-sm text-slate-600">المعاملات المعلقة</div>
            <div class="mt-2 text-2xl font-extrabold text-slate-900">0</div>
            <div class="mt-2 text-xs text-amber-700">تحتاج مراجعة</div>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm ring-1 ring-slate-900/5">
            <div class="text-sm text-slate-600">المستخدمون النشطون</div>
            <div class="mt-2 text-2xl font-extrabold text-slate-900">0</div>
            <div class="mt-2 text-xs text-emerald-700">+3.1% مقارنة بالأمس</div>
        </div>

        <div class="bg-white rounded-2xl p-5 shadow-sm ring-1 ring-slate-900/5">
            <div class="text-sm text-slate-600">إيراد الرسوم</div>
            <div class="mt-2 text-2xl font-extrabold text-slate-900">$0</div>
            <div class="mt-2 text-xs text-slate-500">آخر تحديث قبل 5 دقائق</div>
        </div>
    </div>

    <!-- System Performance -->
    <div class="grid gap-4 lg:grid-cols-3">
        <div class="bg-white rounded-2xl p-5 shadow-sm ring-1 ring-slate-900/5 lg:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-lg font-bold text-slate-900">ملخص أداء النظام</h3>
                    <p class="text-xs text-slate-500">مؤشرات تشغيلية مباشرة</p>
                </div>
                <a href="/admin/transactions" class="px-4 py-2 bg-indigo-600 text-white text-sm font-bold rounded-lg hover:bg-indigo-700">مراجعة المعاملات</a>
            </div>

            <div class="grid gap-3 sm:grid-cols-3">
                <div class="rounded-xl bg-slate-50 p-4">
                    <div class="text-xs text-slate-500">نسبة النجاح</div>
                    <div class="mt-1 text-lg font-extrabold text-slate-900">—%</div>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <div class="text-xs text-slate-500">متوسط زمن المعالجة</div>
                    <div class="mt-1 text-lg font-extrabold text-slate-900">— دقيقة</div>
                </div>
                <div class="rounded-xl bg-slate-50 p-4">
                    <div class="text-xs text-slate-500">طلبات KYC الجديدة</div>
                    <div class="mt-1 text-lg font-extrabold text-slate-900">0</div>
                </div>
            </div>
        </div>

        <!-- Admin Shortcuts -->
        <div class="bg-white rounded-2xl p-5 shadow-sm ring-1 ring-slate-900/5">
            <h3 class="text-lg font-bold text-slate-900 mb-4">اختصارات الإدارة</h3>
            <div class="space-y-2">
                <a href="/admin/users" class="flex items-center gap-3 p-3 rounded-lg bg-slate-50 hover:bg-indigo-50 transition-colors">
                    <span class="text-xl">👥</span>
                    <span class="font-semibold text-slate-700">إدارة المستخدمين</span>
                </a>
                <a href="/admin/transactions" class="flex items-center gap-3 p-3 rounded-lg bg-slate-50 hover:bg-indigo-50 transition-colors">
                    <span class="text-xl">💳</span>
                    <span class="font-semibold text-slate-700">المعاملات</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
