<div class="relative rounded-3xl bg-white dark:bg-gray-900 shadow-[0_4px_20px_rgba(0,0,0,0.08)] border border-gray-100 dark:border-gray-800 p-8 mb-8 transition-all duration-500 hover:shadow-[0_8px_30px_rgba(0,0,0,0.1)]">
    <div class="flex flex-col md:flex-row items-center justify-between gap-6">
        
        <!-- النص -->
        <div class="flex-1">
            <h2 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-2 flex items-center gap-2">
                👋 أهلاً <span class="text-indigo-600 dark:text-indigo-400">{{ auth()->user()->name ?? 'بك' }}</span>
            </h2>
            <p class="text-gray-500 dark:text-gray-400 text-base leading-relaxed">
                مرحبًا بك مجددًا في <span class="font-semibold text-indigo-600 dark:text-indigo-400">لوحة تحكم Souqwe</span> 🚀<br>
                تابع أداء المتجر والمبيعات اليومية بسهولة واحتراف 👇
            </p>
        </div>

        <!-- كرت المبيعات -->
        <div class="bg-gradient-to-br from-indigo-500 via-sky-500 to-cyan-400 rounded-2xl p-6 text-center text-white shadow-lg hover:scale-[1.02] transition-transform duration-300">
            <div class="text-5xl font-extrabold drop-shadow-sm">$3.2k</div>
            <div class="text-sm mt-2 text-white/90">مبيعات اليوم 💰</div>
        </div>
    </div>
</div>
