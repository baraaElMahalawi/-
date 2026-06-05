<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>بوابة غزة المالية - منصة التحويلات المالية</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f8fafc;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.05);
        }

        .gradient-text {
            background: linear-gradient(135deg, #4f46e5 0%, #8b5cf6 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .blob {
            position: absolute;
            filter: blur(40px);
            z-index: -1;
            animation: float 10s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(20px, -20px); }
        }

        .stat-card {
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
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

        .shape-circle {
            border-radius: 50%;
            opacity: 0.6;
        }
    </style>
</head>
<body class="min-h-screen relative overflow-x-hidden">

    <div class="absolute top-0 right-0 w-96 h-96 bg-indigo-200 blob rounded-full mix-blend-multiply filter opacity-40 blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 purple-200 blob rounded-full mix-blend-multiply filter opacity-40 blur-3xl animation-delay-2000" style="animation-delay: 2s;"></div>

   
    <header class="relative">
        <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="h-10 w-10 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-xl flex items-center justify-center shadow-lg shadow-indigo-500/30">
                    <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <span class="text-2xl font-black text-slate-800 tracking-tight">بوابة غزة </span>
            </div>
            <div class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600">
                <a href="/" class="hover:text-indigo-600 transition-colors">الرئيسية</a>
                <a href="/user/transfer" class="hover:text-indigo-600 transition-colors">تحويل جديد</a>
                <a href="/user/transactions" class="hover:text-indigo-600 transition-colors">سجل العمليات</a>
                <a href="/admin/users" class="hover:text-indigo-600 transition-colors">المندوبون</a>
            </div>
            <div class="flex items-center gap-2 sm:gap-3">
                <a href="/auth/login" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-bold hover:bg-indigo-700 transition-colors shadow-sm">
                    تسجيل الدخول
                </a>
                <a href="/auth/register" class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-indigo-200 text-indigo-700 bg-white text-sm font-bold hover:bg-indigo-50 transition-colors">
                    تسجيل مستخدم جديد
                </a>
                <a href="/admin/login" class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-slate-200 text-slate-700 bg-white text-sm font-bold hover:bg-slate-50 transition-colors">
                    دخول الأدمن
                </a>
            </div>
        </nav>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-10">

        
        <section class="relative rounded-3xl bg-white p-8 md:p-10 shadow-xl overflow-hidden">
            <div class="absolute top-0 left-0 w-64 h-64 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10"></div>
            <div class="absolute bottom-0 right-0 w-48 h-48 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-10"></div>

            <div class="relative flex flex-col lg:flex-row items-center justify-between gap-8">
                <div class="text-center lg:text-right space-y-4">
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-indigo-50 text-indigo-700 text-sm font-bold">
                        <span class="relative flex h-2 w-2">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400 opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-indigo-500"></span>
                        </span>
                        متاح الآن
                    </div>
                    <h1 class="text-4xl md:text-5xl font-black text-slate-800 leading-tight">
                        مرحباً بك في <br>
                        <span class="gradient-text">بوابة غزة المالية</span>
                    </h1>
                    <p class="text-lg text-slate-500 max-w-xl">
                        منصتك الشاملة للحوالات المالية الدولية. حول أموالك بأمان وسرعة إلى أي مكان في العالم.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="/auth/login" class="btn-primary inline-flex items-center justify-center gap-2 bg-indigo-600 text-white px-8 py-3.5 rounded-xl font-bold shadow-lg shadow-indigo-600/30 hover:bg-indigo-700 hover:shadow-xl transition-all">
                        تسجيل الدخول
                    </a>
                    <a href="/auth/register" class="inline-flex items-center justify-center gap-2 bg-white text-slate-700 border border-slate-200 px-8 py-3.5 rounded-xl font-bold hover:bg-slate-50 transition-colors">
                        تسجيل مستخدم جديد
                    </a>
                    <a href="/admin/login" class="inline-flex items-center justify-center gap-2 bg-slate-900 text-white px-8 py-3.5 rounded-xl font-bold hover:bg-slate-800 transition-colors">
                        دخول الأدمن
                    </a>
                </div>
            </div>
        </section>

        <section class="grid md:grid-cols-3 gap-6">
        
            <article class="group stat-card relative bg-white rounded-2xl p-6 border border-slate-100 shadow-sm hover:border-indigo-200">
                <div class="absolute top-6 left-6 w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div class="mt-16">
                    <h3 class="text-xl font-bold text-slate-800 mb-2">سرعة فائقة</h3>
                    <p class="text-slate-500 leading-relaxed">تحويلاتك تصل خلال دقائق عبر شبكتنا الآلية المتطورة.</p>
                </div>
            </article>

            
            <article class="group stat-card relative bg-white rounded-2xl p-6 border border-slate-100 shadow-sm hover:border-emerald-200">
                <div class="absolute top-6 left-6 w-12 h-12 rounded-xl bg-emerald-50 flex items-center justify-center text-emerald-600 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                </div>
                <div class="mt-16">
                    <h3 class="text-xl font-bold text-slate-800 mb-2">أمان مشدد</h3>
                    <p class="text-slate-500 leading-relaxed">نظام حماية متعدد الطبقات يضمن سلامة أموالك ومعلوماتك.</p>
                </div>
            </article>

            
            <article class="group stat-card relative bg-white rounded-2xl p-6 border border-slate-100 shadow-sm hover:border-purple-200">
                <div class="absolute top-6 left-6 w-12 h-12 rounded-xl bg-purple-50 flex items-center justify-center text-purple-600 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div class="mt-16">
                    <h3 class="text-xl font-bold text-slate-800 mb-2">شفافية تامة</h3>
                    <p class="text-slate-500 leading-relaxed">شاهد جميع الرسوم والقيمة الصافية قبل التأكيد.</p>
                </div>
            </article>
        </section>


        <section class="bg-white rounded-2xl shadow-lg border border-slate-100 overflow-hidden">

        <div class="bg-slate-50 border-b border-slate-100 px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="p-2 bg-indigo-100 rounded-lg text-indigo-600">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-slate-800">نظرة عامة على الحساب</h2>
                        <p class="text-xs text-slate-500">آخر تحديث: الآن</p>
                    </div>
                </div>
                <button class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">عرض التفاصيل</button>
            </div>

            <div class="p-6 grid grid-cols-2 md:grid-cols-4 gap-4">
