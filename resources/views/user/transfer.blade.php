<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تحويل جديد - بوابة غزة المالية</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Cairo', sans-serif;
            background-color: #f8fafc;
            overflow-y: auto;
            min-height: 100vh;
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
        .btn-primary:hover::before { left: 100%; }
    </style>
</head>
<body class="min-h-screen relative">
    <div class="blob top-0 right-0 w-96 h-96 bg-indigo-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
    <div class="blob bottom-0 left-0 w-96 h-96 bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-30" style="animation-delay: 2s;"></div>

    <header class="bg-white border-b border-slate-200/60 shadow-sm sticky top-0 z-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-black text-slate-900 tracking-tight">
                        بوابة غزة المالية - <span class="text-indigo-600">تحويل جديد</span>
                    </h1>
                    <p class="text-sm text-slate-500 mt-1">أدخل بيانات الحوالة، ثم أكد العملية لإرسالها إلى مراجعة الأدمن.</p>
                </div>
                <div class="flex items-center gap-2 text-sm">
                    <a href="/user/home" class="text-slate-400 hover:text-indigo-600 transition-colors">الرئيسية</a>
                    <svg class="w-4 h-4 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
                    <span class="text-indigo-600 font-semibold">تحويل جديد</span>
                </div>
            </div>
        </div>
    </header>

    <main class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 pb-20">
    
            <div class="grid gap-6 lg:grid-cols-3">
            <section class="lg:col-span-2 rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-900/5">
                <form method="POST" action="#" class="space-y-6">
                    
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">من العملة</label>
<select id="fromCurrency" name="from_currency" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                                <option value="USD">USD - دولار أمريكي</option>
                                <option value="ILS">ILS - شيكل إسرائيلي</option>
                                <option value="JOD">JOD - دينار أردني</option>
                                <option value="EGP">EGP - جنيه مصري</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">إلى العملة</label>
<select id="toCurrency" name="to_currency" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                                <option value="USD">USD - دولار أمريكي</option>
                                <option value="ILS">ILS - شيكل إسرائيلي</option>
                                <option value="JOD">JOD - دينار أردني</option>
                                <option value="EGP">EGP - جنيه مصري</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">دولة المستلم</label>
                            <input name="country_to" type="text" value="" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">المبلغ</label>
<input id="amount" name="amount" type="number" min="1" step="0.01" value="" oninput="window.transferCalculator.update()" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2 mt-2">
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">اسم المستفيد</label>
                            <input name="recipient_name" type="text" value="" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">رقم حساب/محفظة المستفيد</label>
                            <input name="recipient_account" type="text" value="" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">اسم البنك/المحفظة</label>
                        <input name="recipient_bank_wallet" type="text" value="" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">سبب التحويل</label>
                        <input name="transfer_reason" type="text" value="" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm text-slate-900">
                    </div>

                    <input type="hidden" id="payment_channel_details" name="payment_channel_details" value="">
                    <div class="rounded-xl border border-indigo-100 bg-indigo-50/50 px-4 py-3">
                        <label class="block text-sm font-semibold text-slate-700 mb-1">بيانات الدفع </label>
                        <p class="text-sm text-indigo-800 font-semibold" id="paymentHint"></p>
                    </div>

                    <div class="rounded-xl bg-slate-50 p-5 border border-slate-100">
                        <div class="grid gap-4 sm:grid-cols-3">
                            <div class="bg-white rounded-xl p-4">
                                <div class="text-xs text-slate-500">المبلغ المرسل</div>
                                <div class="mt-1 text-lg font-black text-slate-900" id="calcAmountSent">—</div>
                            </div>
                            <div class="bg-white rounded-xl p-4">
                                <div class="text-xs text-slate-500">الرسوم</div>
                                <div class="mt-1 text-lg font-black text-slate-900" id="calcFee">—</div>
                            </div>
                            <div class="bg-white rounded-xl p-4">
                                <div class="text-xs text-slate-500">الصافي للمستفيد</div>
                                <div class="mt-1 text-lg font-black text-indigo-600" id="calcAmountReceived">—</div>
                            </div>
                        </div>
                        <div class="mt-4 text-xs text-slate-500" id="calcFeeRule">أدخل المبلغ لحساب التكلفة</div>
                    </div>

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between pt-4 border-t border-slate-100">
                        <div>
                            <div class="text-xs text-slate-500">ملخص العملية</div>
                            <div class="text-sm font-bold text-slate-900" id="calcSummary">—</div>
                        </div>
                        <button type="submit" class="btn-primary inline-flex items-center justify-center gap-2 bg-indigo-600 text-white px-8 py-4 rounded-xl font-bold shadow-lg shadow-indigo-600/30 hover:bg-indigo-700 hover:shadow-xl transition-all">
                            إنشاء طلب التحويل
                        </button>
                    </div>
                </form>
            </section>

            <aside class="space-y-6">
                <div class="rounded-2xl bg-gradient-to-br from-indigo-600 to-violet-600 p-6 text-white shadow-lg">
                    <div class="text-sm opacity-80">معدل العمولة الحالي</div>
                    <div class="mt-2 text-4xl font-black">0%</div>
                    <div class="mt-4 text-sm opacity-80">رسوم ثابتة شفافة</div>
                </div>
            </aside>
        </div>
    </main>

<script>
        window.transferCalculator = {
            feeRate: 0.00,
            paymentDetailsByCurrency: {},

            update: function() {
                const amount = parseFloat(document.getElementById('amount').value) || 0;
                const fromCurrency = document.getElementById('fromCurrency').value;
                const toCurrency = document.getElementById('toCurrency').value;
                const fee = amount * this.feeRate;
                const amountReceived = amount - fee;

                document.getElementById('calcAmountSent').textContent = amount > 0 ? `${amount.toFixed(2)} ${fromCurrency}` : '—';
                document.getElementById('calcFee').textContent = amount > 0 ? `${fee.toFixed(2)} ${fromCurrency}` : '—';
                document.getElementById('calcAmountReceived').textContent = amount > 0 ? `${amountReceived.toFixed(2)} ${toCurrency}` : '—';
                document.getElementById('calcFeeRule').textContent = amount > 0
                    ? `عمولة ثابتة ${(this.feeRate * 100).toFixed(2)}% من المبلغ`
                    : 'أدخل المبلغ لحساب التكلفة';
                document.getElementById('calcSummary').textContent = amount > 0
                    ? `إرسال ${amount.toFixed(2)} ${fromCurrency} = ${amountReceived.toFixed(2)} ${toCurrency}`
                    : '—';

                const hint = this.paymentDetailsByCurrency[fromCurrency] || 'لا توجد بيانات دفع معرفة لهذه العملة';
                document.getElementById('paymentHint').textContent = `بيانات الدفع   : ${hint}`;
                document.getElementById('payment_channel_details').value = hint;
            }
        };

        document.getElementById('fromCurrency').addEventListener('change', () => window.transferCalculator.update());
        document.getElementById('toCurrency').addEventListener('change', () => window.transferCalculator.update());
        window.transferCalculator.update();
    </script>
</body>
</html>
