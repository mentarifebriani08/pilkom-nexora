
<x-app-layout>
    <div class="min-h-screen bg-[#f3f8f5]">

        <div class="max-w-[1500px] mx-auto px-5 sm:px-7 lg:px-9 py-8">

            {{-- TOP HEADER --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
                <div>
                    <p class="text-sm font-semibold text-emerald-600">
                        PILKOM NEXORA / TALENT SPACE
                    </p>
                    <h1 class="text-2xl md:text-3xl font-extrabold text-[#183d32] mt-2">
                        Dashboard Overview
                    </h1>
                    <p class="text-sm text-gray-500 mt-1">
                        Selamat datang kembali, {{ auth()->user()->name }}!
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <div class="bg-white border border-green-100 rounded-2xl px-4 py-3 shadow-sm">
                        <p class="text-xs text-gray-400">Your Account</p>
                        <p class="text-sm font-bold text-emerald-800">Talent Member</p>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-emerald-500 to-lime-400 flex items-center justify-center text-white font-bold text-lg shadow-md">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                </div>
            </div>

            {{-- HERO --}}
            <section class="relative overflow-hidden rounded-[28px] bg-gradient-to-br from-[#123d32] via-[#17664e] to-[#26966d] p-7 md:p-10 shadow-xl shadow-emerald-900/10">
                <div class="absolute -right-16 -top-24 w-80 h-80 rounded-full border-[45px] border-white/10"></div>
                <div class="absolute right-40 -bottom-32 w-72 h-72 rounded-full bg-lime-300/10 blur-2xl"></div>
                <div class="absolute right-10 top-10 w-24 h-24 rounded-full bg-white/5"></div>

                <div class="relative z-10 max-w-2xl">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/15 px-4 py-2 text-xs font-bold tracking-wider text-lime-200">
                        <span class="w-2 h-2 rounded-full bg-lime-300"></span>
                        YOUR CAREER JOURNEY STARTS HERE
                    </span>

                    <h2 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-white mt-6 leading-tight">
                        Unlock Your <span class="text-lime-300">Potential.</span>
                        <br>
                        Shape Your Future.
                    </h2>

                    <p class="text-sm md:text-base text-green-100/90 mt-5 leading-relaxed max-w-xl">
                        Kenali kemampuanmu, bangun portofolio profesional,
                        dan temukan peluang karier yang sesuai dengan potensimu.
                    </p>

                    <div class="flex flex-wrap gap-3 mt-7">
                        <a href="{{ route('profile.edit') }}"
                           class="inline-flex items-center gap-2 rounded-xl bg-lime-300 hover:bg-lime-200 px-5 py-3 text-sm font-extrabold text-[#173d30] transition duration-300 hover:-translate-y-1 shadow-lg">
                            Lengkapi Profil
                            <span>→</span>
                        </a>

                        <a href="#explore"
                           class="inline-flex items-center gap-2 rounded-xl border border-white/30 bg-white/10 hover:bg-white/20 px-5 py-3 text-sm font-semibold text-white transition">
                            Explore Features
                        </a>
                    </div>
                </div>
            </section>

            {{-- STATISTICS --}}
            <section class="mt-9">
                <div class="flex items-end justify-between mb-5">
                    <div>
                        <p class="text-xs font-bold tracking-widest text-emerald-600 uppercase">At a glance</p>
                        <h2 class="text-xl font-extrabold text-[#183d32] mt-1">Talent Overview</h2>
                        <p class="text-sm text-gray-500 mt-1">Ringkasan perjalanan pengembangan kariermu.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                    <div class="group bg-white rounded-2xl p-5 border border-emerald-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition duration-300">
                        <div class="flex items-center justify-between">
                            <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl">👤</div>
                            <span class="text-xs font-bold text-emerald-600 bg-emerald-50 rounded-lg px-3 py-1">PROFILE</span>
                        </div>
                        <p class="text-sm text-gray-500 mt-5">Profil Talenta</p>
                        <h3 class="text-2xl font-extrabold text-[#183d32] mt-1">Belum Lengkap</h3>
                        <p class="text-xs text-gray-400 mt-2">Mulai bangun profil profesionalmu</p>
                    </div>

                    <div class="group bg-white rounded-2xl p-5 border border-blue-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition duration-300">
                        <div class="flex items-center justify-between">
                            <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center text-xl">🎯</div>
                            <span class="text-xs font-bold text-blue-600 bg-blue-50 rounded-lg px-3 py-1">SKILLS</span>
                        </div>
                        <p class="text-sm text-gray-500 mt-5">Kompetensi</p>
                        <h3 class="text-2xl font-extrabold text-[#183d32] mt-1">0 Kompetensi</h3>
                        <p class="text-xs text-gray-400 mt-2">Kelola kemampuan yang kamu miliki</p>
                    </div>

                    <div class="group bg-white rounded-2xl p-5 border border-orange-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition duration-300">
                        <div class="flex items-center justify-between">
                            <div class="w-12 h-12 rounded-2xl bg-orange-100 text-orange-700 flex items-center justify-center text-xl">💼</div>
                            <span class="text-xs font-bold text-orange-600 bg-orange-50 rounded-lg px-3 py-1">CAREER</span>
                        </div>
                        <p class="text-sm text-gray-500 mt-5">Lamaran Aktif</p>
                        <h3 class="text-2xl font-extrabold text-[#183d32] mt-1">0 Lamaran</h3>
                        <p class="text-xs text-gray-400 mt-2">Pantau proses rekrutmenmu</p>
                    </div>

                    <div class="group bg-white rounded-2xl p-5 border border-purple-100 shadow-sm hover:shadow-lg hover:-translate-y-1 transition duration-300">
                        <div class="flex items-center justify-between">
                            <div class="w-12 h-12 rounded-2xl bg-purple-100 text-purple-700 flex items-center justify-center text-xl">✨</div>
                            <span class="text-xs font-bold text-purple-600 bg-purple-50 rounded-lg px-3 py-1">MATCHING</span>
                        </div>
                        <p class="text-sm text-gray-500 mt-5">Peluang Karier</p>
                        <h3 class="text-2xl font-extrabold text-[#183d32] mt-1">Eksplorasi</h3>
                        <p class="text-xs text-gray-400 mt-2">Temukan peluang yang relevan</p>
                    </div>

                </div>
            </section>

            {{-- FEATURES --}}
            <section id="explore" class="mt-11">
                <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-3 mb-6">
                    <div>
                        <p class="text-xs font-bold tracking-widest text-emerald-600 uppercase">Discover NEXORA</p>
                        <h2 class="text-2xl font-extrabold text-[#183d32] mt-1">Explore Your Potential</h2>
                        <p class="text-sm text-gray-500 mt-1">Semua kebutuhan pengembangan karier dalam satu platform.</p>
                    </div>
                    <span class="text-xs font-semibold text-emerald-700 bg-emerald-100 px-4 py-2 rounded-full w-fit">
                        06 Core Features
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">

                    {{-- Feature 1 --}}
                    <div class="group bg-white rounded-3xl p-6 border border-emerald-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-emerald-100 to-green-200 flex items-center justify-center text-2xl">🧩</div>
                        <h3 class="text-lg font-extrabold text-[#183d32] mt-5">Competency Mapping</h3>
                        <p class="text-sm text-gray-500 leading-relaxed mt-2">Kelola dan petakan kemampuan berdasarkan bidang keahlian serta tingkat penguasaan yang kamu miliki.</p>
                        <div class="mt-5 flex items-center justify-between">
                            <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-3 py-2 rounded-lg">Pemetaan Kompetensi</span>
                            <span class="text-emerald-600 group-hover:translate-x-1 transition">→</span>
                        </div>
                    </div>

                    {{-- Feature 2 --}}
                    <div class="group bg-white rounded-3xl p-6 border border-orange-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-orange-100 to-amber-200 flex items-center justify-center text-2xl">📊</div>
                        <h3 class="text-lg font-extrabold text-[#183d32] mt-5">Skill Gap Analyzer</h3>
                        <p class="text-sm text-gray-500 leading-relaxed mt-2">Kenali kesenjangan antara kemampuanmu dan kompetensi yang dibutuhkan oleh industri.</p>
                        <div class="mt-5 flex items-center justify-between">
                            <span class="text-xs font-bold text-orange-700 bg-orange-50 px-3 py-2 rounded-lg">Analisis Kompetensi</span>
                            <span class="text-orange-600 group-hover:translate-x-1 transition">→</span>
                        </div>
                    </div>

                    {{-- Feature 3 --}}
                    <div class="group bg-white rounded-3xl p-6 border border-blue-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-100 to-cyan-200 flex items-center justify-center text-2xl">🤝</div>
                        <h3 class="text-lg font-extrabold text-[#183d32] mt-5">Smart Talent Matching</h3>
                        <p class="text-sm text-gray-500 leading-relaxed mt-2">Temukan peluang karier yang relevan berdasarkan kompetensi dan portofolio yang kamu miliki.</p>
                        <div class="mt-5 flex items-center justify-between">
                            <span class="text-xs font-bold text-blue-700 bg-blue-50 px-3 py-2 rounded-lg">Pencocokan Talenta</span>
                            <span class="text-blue-600 group-hover:translate-x-1 transition">→</span>
                        </div>
                    </div>

                    {{-- Feature 4 --}}
                    <div class="group bg-white rounded-3xl p-6 border border-purple-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-purple-100 to-fuchsia-200 flex items-center justify-center text-2xl">📁</div>
                        <h3 class="text-lg font-extrabold text-[#183d32] mt-5">Digital Portfolio</h3>
                        <p class="text-sm text-gray-500 leading-relaxed mt-2">Bangun portofolio digital berisi proyek, pengalaman, karya, dan sertifikasi profesional.</p>
                        <div class="mt-5 flex items-center justify-between">
                            <span class="text-xs font-bold text-purple-700 bg-purple-50 px-3 py-2 rounded-lg">Profil Profesional</span>
                            <span class="text-purple-600 group-hover:translate-x-1 transition">→</span>
                        </div>
                    </div>

                    {{-- Feature 5 --}}
                    <div class="group bg-white rounded-3xl p-6 border border-lime-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-lime-100 to-yellow-200 flex items-center justify-center text-2xl">🔎</div>
                        <h3 class="text-lg font-extrabold text-[#183d32] mt-5">Opportunity Recommendation</h3>
                        <p class="text-sm text-gray-500 leading-relaxed mt-2">Dapatkan rekomendasi lowongan dan kesempatan karier sesuai profil serta kompetensimu.</p>
                        <div class="mt-5 flex items-center justify-between">
                            <span class="text-xs font-bold text-lime-700 bg-lime-50 px-3 py-2 rounded-lg">Rekomendasi Peluang</span>
                            <span class="text-lime-700 group-hover:translate-x-1 transition">→</span>
                        </div>
                    </div>

                    {{-- Feature 6 --}}
                    <div class="group bg-white rounded-3xl p-6 border border-pink-100 shadow-sm hover:shadow-xl hover:-translate-y-1 transition duration-300">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-pink-100 to-rose-200 flex items-center justify-center text-2xl">📨</div>
                        <h3 class="text-lg font-extrabold text-[#183d32] mt-5">My Applications</h3>
                        <p class="text-sm text-gray-500 leading-relaxed mt-2">Pantau perkembangan lamaran dan tahapan seleksi dari perusahaan yang kamu tuju.</p>
                        <div class="mt-5 flex items-center justify-between">
                            <span class="text-xs font-bold text-pink-700 bg-pink-50 px-3 py-2 rounded-lg">Recruitment Tracker</span>
                            <span class="text-pink-600 group-hover:translate-x-1 transition">→</span>
                        </div>
                    </div>

                </div>
            </section>

            {{-- CAREER INSIGHT --}}
            <section class="mt-10">
                <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#e0f2e8] via-[#eaf7f0] to-[#e6f1ff] border border-emerald-100 p-7 md:p-9">
                    <div class="absolute -right-10 -top-16 w-52 h-52 rounded-full bg-white/60"></div>

                    <div class="relative z-10 max-w-2xl">
                        <span class="text-xs font-extrabold tracking-widest text-emerald-700 uppercase">Your Next Step</span>
                        <h2 class="text-2xl font-extrabold text-[#183d32] mt-3">Build Your Professional Identity.</h2>
                        <p class="text-sm text-gray-600 leading-relaxed mt-3">
                            Profil dan kompetensi yang terdata dengan baik akan membantu sistem mengenali potensimu dan memberikan rekomendasi peluang karier yang lebih relevan.
                        </p>
                        <a href="{{ route('profile.edit') }}"
                           class="inline-flex items-center gap-2 mt-6 rounded-xl bg-[#17664e] hover:bg-[#124d3c] px-5 py-3 text-sm font-bold text-white shadow-md transition hover:-translate-y-1">
                            Mulai Lengkapi Profil <span>→</span>
                        </a>
                    </div>
                </div>
            </section>

            {{-- FOOTER --}}
            <footer class="mt-10 pb-4 flex flex-col sm:flex-row items-center justify-between gap-3 border-t border-emerald-100 pt-6">
                <div>
                    <p class="font-extrabold text-emerald-800 tracking-wide">PILKOM NEXORA</p>
                    <p class="text-xs text-gray-400 mt-1">Empowering Talent, Connecting Opportunities.</p>
                </div>
                <p class="text-xs text-gray-400">
                    © {{ date('Y') }} PILKOM NEXORA. All rights reserved.
                </p>
            </footer>

        </div>
    </div>
</x-app-layout>
