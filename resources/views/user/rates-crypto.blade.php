<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الأسعار والتحويل - بوابة غزة المالية</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Cairo', sans-serif; 
            background-color: #f8fafc;
            min-height: 100vh;
            overflow-y: auto;
        }
        
        .blob {
            position: fixed;
            filter: blur(60px);
            z-index: -1;
            animation: float 10s infinite ease-in-out;
            pointer-events: none;
        }
        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(30px, -30px); }
        }

        .btn-primary {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s;
        }
        .btn-primary:hover::before {
            left: 100%;
        }

        .stat-card {
            transition: all 0.3s ease;
        }
        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body class="min-h-screen relative">

    <div class="blob top-0 right-0 w-96 h-96 bg-indigo-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
    <div class="blob bottom-0 left-0 w-96 h-96 bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30" style="animation-delay: 2s;"></div>

    <header class="bg-white border-b border-slate-200/60 shadow-sm sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="h-10 w-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/30">
                        <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-2xl font-black text-slate-800 tracking-tight">بوابة غزة </span>
                </div>
                <div class="flex items-center gap-2 text-sm">
                    <a href="#" class="text-slate-400 hover:text-indigo-600 transition-colors">الرئيسية</a>
                    <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                    <span class="text-indigo-600 font-semibold">الأسعار</span>
                </div>
            </div>
        </div>
    </header>


    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-slate-900">الأسعار والتحويل</h1>
                <p class="mt-1 text-slate-500">تابع أسعار الصرف الرقمية والتقليدية مع ملخص سريع للتغيرات.</p>
            </div>
            <a href="/user/transfer" class="btn-primary inline-flex items-center justify-center gap-2 bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-indigo-600/30 hover:bg-indigo-700 transition-all">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                </svg>
                الانتقال للتحويل
            </a>
        </div>

        
        <section class="bg-white rounded-2xl shadow-sm ring-1 ring-slate-900/5 overflow-hidden">
            <div class="bg-slate-50 border-b border-slate-100 px-6 py-4">
                <h3 class="text-lg font-bold text-slate-900 flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                    جدول الأسعار (محدث تلقائيًا)
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[800px]">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">الزوج</th>
                            <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">سعر الشراء</th>
                            <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">سعر البيع</th>
                            <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">التغير اليومي</th>
                            <th class="px-6 py-4 text-right text-sm font-bold text-slate-600">آخر تحديث</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        
                            <tr class="hover:bg-slate-50 transition-colors">
                                <td class="px-6 py-4 font-bold text-slate-900">—</td>
                                <td class="px-6 py-4 text-slate-700">0</td>
                                <td class="px-6 py-4 text-slate-700">0</td>
                                <td class="px-6 py-4">
                                    
                                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full — text-xs font-bold">
                                        
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18" /></svg>
                                        
                                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" /></svg>
                                        
                                        —0%
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-500">—</td>
                            </tr>
                        
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-slate-500">لا توجد أسعار متاحة حالياً.</td>
                            </tr>
                        
                    </tbody>
                </table>
            </div>
        </section>


        <section class="grid gap-5 md:grid-cols-3">
            <article class="stat-card bg-white rounded-2xl p-6 shadow-sm ring-1 ring-slate-900/5">
                <div class="flex items-center gap-3 mb-4">
                    <div class="p-2.5 bg-blue-50 rounded-xl text-blue-600">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">تنبيه الأسعار</h3>
                </div>
                <p class="text-slate-500 text-sm">يمكنك متابعة التغيرات قبل تنفيذ التحويل.</p>
            </article>

            <article class="stat-card bg-white rounded-2xl p-6 shadow-sm ring-1 ring-slate-900/5">
                <div class="flex items-center gap-3 mb-4">
                    <div class="p-2.5 bg-emerald-50 rounded-xl text-emerald-600">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">أفضل توقيت</h3>
                </div>
                <p class="text-slate-500 text-sm">المؤشر الحالي مناسب للتحويلات متوسطة القيمة.</p>
            </article>


            <article class="stat-card bg-white rounded-2xl p-6 shadow-sm ring-1 ring-slate-900/5">
                <div class="flex items-center gap-3 mb-4">
                    <div class="p-2.5 bg-purple-50 rounded-xl text-purple-600">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900">نصيحة اليوم</h3>
                </div>
                <p class="text-slate-500 text-sm">قارن بين أكثر من زوج قبل تأكيد العملية.</p>
            </article>
        </section>

    </main>
</body>
</html>
