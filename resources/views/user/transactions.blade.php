<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>سجل المعاملات - بوابة غزة المالية</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background-color: #f8fafc; min-height: 100vh; overflow-y: auto; }
        .blob { position: fixed; filter: blur(60px); z-index: -1; animation: float 10s infinite ease-in-out; pointer-events: none; }
        @keyframes float { 0%, 100% { transform: translate(0, 0); } 50% { transform: translate(30px, -30px); } }
        .btn-primary { position: relative; overflow: hidden; transition: all 0.3s ease; }
        .btn-primary::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent); transition: 0.5s; }
        .btn-primary:hover::before { left: 100%; }
    </style>
</head>
<body class="min-h-screen relative">
    <div class="blob top-0 right-0 w-96 h-96 bg-indigo-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
    <div class="blob bottom-0 left-0 w-96 h-96 bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30" style="animation-delay: 2s;"></div>

    <header class="bg-white border-b border-slate-200/60 shadow-sm sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
            <h1 class="text-2xl font-black text-slate-800">بوابة غزة المالية - سجل المعاملات</h1>
            <a href="/user/transfer" class="btn-primary inline-flex items-center justify-center gap-2 bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-indigo-600/30 hover:bg-indigo-700 transition-all">
                تحويل جديد
            </a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    
        <section class="grid gap-4 sm:grid-cols-5">
            <div class="bg-white rounded-xl p-4 shadow-sm ring-1 ring-slate-900/5"><div class="text-xs text-slate-500">الإجمالي</div><div class="text-lg font-black text-slate-900">—</div></div>
            <div class="bg-white rounded-xl p-4 shadow-sm ring-1 ring-slate-900/5"><div class="text-xs text-slate-500">قيد الانتظار</div><div class="text-lg font-black text-amber-600">—</div></div>
            <div class="bg-white rounded-xl p-4 shadow-sm ring-1 ring-slate-900/5"><div class="text-xs text-slate-500">معتمدة</div><div class="text-lg font-black text-indigo-600">—</div></div>
            <div class="bg-white rounded-xl p-4 shadow-sm ring-1 ring-slate-900/5"><div class="text-xs text-slate-500">مكتملة</div><div class="text-lg font-black text-emerald-600">—</div></div>
            <div class="bg-white rounded-xl p-4 shadow-sm ring-1 ring-slate-900/5"><div class="text-xs text-slate-500">مرفوضة</div><div class="text-lg font-black text-rose-600">—</div></div>
        </section>

        <section class="bg-white rounded-2xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[950px]">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">المرجع</th>
                            <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">التاريخ</th>
                            <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">من/إلى</th>
                            <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">المبلغ</th>
                            <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">الرسوم</th>
                            <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">الصافي</th>
                            <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">الحالة</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 font-bold text-slate-900">—</td>
                                <td class="px-6 py-4 text-slate-600">2026-01-01 12:00</td>
                                <td class="px-6 py-4 text-slate-700">— → —</td>
                                <td class="px-6 py-4 font-bold text-slate-900">0</td>
                                <td class="px-6 py-4 text-slate-600">0</td>
                                <td class="px-6 py-4 text-indigo-700 font-bold">0</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-slate-100 text-slate-700 text-xs font-bold">
                                        —
                                    </span>
                                </td>
                            </tr>
                        
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-slate-500">لا توجد معاملات حتى الآن.</td>
                            </tr>
                        
                    </tbody>
                </table>
            </div>
        </section>
    </main>
</body>
</html>
