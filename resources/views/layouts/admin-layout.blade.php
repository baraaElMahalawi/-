<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'لوحة الإدارة - بوابة Gaza المالية')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body { 
            font-family: 'Cairo', sans-serif; 
            background-color: #f8fafc;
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
    </style>
    @yield('styles')
</head>
<body class="min-h-screen bg-slate-50 relative">
    <!-- Background Blobs -->
    <div class="blob top-0 right-0 w-80 h-80 bg-rose-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
    <div class="blob bottom-0 left-0 w-80 h-80 bg-orange-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30" style="animation-delay: 2s;"></div>

    <!-- Header -->
    <header class="bg-white border-b border-slate-200/60 shadow-sm sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between">
            <div class="flex items-center gap-4">
                <h1 class="text-xl font-black text-slate-800">بوابة Gaza المالية - الإدارة</h1>
                <span class="px-2 py-1 bg-rose-100 text-rose-700 text-xs font-bold rounded-md">لوحة التحكم</span>
            </div>
            <div class="flex items-center gap-4">
                <a href="/admin/users" class="px-3 py-2 text-sm font-semibold text-slate-600 hover:text-rose-600 transition-colors">المستخدمون</a>
                <a href="/admin/transactions" class="px-3 py-2 text-sm font-semibold text-slate-600 hover:text-rose-600 transition-colors">المعاملات</a>
                <a href="/admin/logout" class="px-4 py-2 bg-rose-600 text-white text-sm font-bold rounded-lg hover:bg-rose-700 transition-colors">خروج</a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @yield('content')
    </main>
</body>
</html>
