<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دخول المسؤول - بوابة غزة المالية</title>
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
            filter: blur(80px);
            z-index: -1;
            animation: float 10s infinite ease-in-out;
            pointer-events: none;
        }
        @keyframes float {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(30px, -30px); }
        }

        .auth-primary-btn {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .auth-primary-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: 0.5s;
        }
        .auth-primary-btn:hover::before {
            left: 100%;
        }

        .input-field:focus {
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        }
    </style>
</head>
<body class="min-h-screen relative flex items-center justify-center">


    <div class="blob top-0 right-20 w-96 h-96 bg-rose-200 rounded-full mix-blend-multiply filter blur-3xl opacity-40"></div>
    <div class="blob bottom-0 left-20 w-96 h-96 bg-orange-200 rounded-full mix-blend-multiply filter blur-3xl opacity-40" style="animation-delay: 2s;"></div>

    
    <div class="w-full max-w-6xl mx-auto px-4 py-8">
        
        <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 items-center">
            
            
            <aside class="text-center lg:text-right space-y-6">
                <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-rose-50 text-rose-700 text-sm font-bold">
                    🛡️ منطقة الإدارة
                </div>
                <h1 class="text-4xl lg:text-5xl font-black text-slate-900 leading-tight">
                    بوابة <span class="text-rose-600">المسؤول</span>
                </h1>
                <p class="text-lg text-slate-600 max-w-md">
                    الدخول إلى لوحة الإدارة محمي ويتطلب بيانات المسؤول المعتمدة.
                </p>

                <ul class="space-y-4 text-slate-600">
                    <li class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-full bg-rose-100 flex items-center justify-center text-rose-600">🛡️</span>
                        <span>وصول مقيد للمسؤول فقط</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-600">📊</span>
                        <span>إدارة المستخدمين والمعاملات من لوحة واحدة</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-orange-600">🔐</span>
                        <span>جلسة إدارة منفصلة عن المستخدم العادي</span>
                    </li>
                </ul>

                <div class="flex flex-wrap gap-4 pt-4">
                    <a href="/auth/login" class="px-4 py-2 text-sm font-semibold text-slate-600 hover:text-rose-600 transition-colors">
                        ← دخول المستخدم
                    </a>
                    <a href="/" class="px-4 py-2 text-sm font-semibold text-slate-600 hover:text-rose-600 transition-colors">
                        العودة للرئيسية →
                    </a>
                </div>
            </aside>

            
            <div class="bg-white rounded-3xl shadow-xl ring-1 ring-slate-900/5 p-8 lg:p-10">
                <div class="mb-8">
                    <h2 class="text-2xl font-black text-slate-900">تسجيل دخول المسؤول</h2>
                    <p class="mt-2 text-slate-500">أدخل اسم المستخدم وكلمة المرور الخاصة بالإدارة</p>
                </div>

                
                <div class="hidden rounded-xl bg-rose-50 p-3 text-sm text-rose-700 mb-4" id="errorMsg">
                    اسم المستخدم أو كلمة المرور غير صحيحة
                </div>

<form class="space-y-5" method="POST" action="{{ route('admin.login') }}">
                    @csrf
                    
                    @if(session('error'))
                        <div class="rounded-xl bg-rose-50 p-3 text-sm text-rose-700">
                            {{ session('error') }}
                        </div>
                    @endif
                    
                    <div>
                        <label for="admin_username" class="block text-sm font-semibold text-slate-700 mb-2">اسم المستخدم</label>
                        <input id="admin_username" name="username" type="text" placeholder="admin" 
                            class="input-field w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-900 placeholder-slate-400 focus:border-rose-500 focus:outline-none transition-all">
                    </div>

                    <div>
                        <label for="admin_password" class="block text-sm font-semibold text-slate-700 mb-2">كلمة المرور</label>
                        <input id="admin_password" name="password" type="password" placeholder="••••••••" 
                            class="input-field w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-sm text-slate-900 placeholder-slate-400 focus:border-rose-500 focus:outline-none transition-all">
                    </div>

                    <button type="submit" class="auth-primary-btn w-full bg-rose-600 text-white px-6 py-4 rounded-xl font-bold shadow-lg shadow-rose-600/30 hover:bg-rose-700 hover:shadow-xl transition-all">
                        دخول لوحة الإدارة
                    </button>
                </form>
            </div>

        </div>
    </div>
</body>
</html>
