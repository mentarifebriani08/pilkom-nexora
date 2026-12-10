
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-1">
            <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#7c9b88]">
                ADMIN PRODI / MANAJEMEN
            </p>
            <h2 class="text-2xl font-bold text-[#173f35]">
                Detail Talenta
            </h2>
            <p class="text-sm text-gray-500">
                Informasi lengkap mahasiswa talenta Pendidikan Ilmu Komputer.
            </p>
        </div>
    </x-slot>

    @php
        $profile = $talent->talentProfile;
    @endphp

    <div class="min-h-screen bg-[#f7f8f2] py-8">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">

            {{-- TOMBOL KEMBALI --}}
            <div>
                <a href="{{ route('admin.talents.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-[#456b50] transition hover:text-[#173f35]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 19l-7-7 7-7"/>
                    </svg>
                    Kembali ke Data Talenta
                </a>
            </div>

            {{-- IDENTITAS --}}
            <div class="overflow-hidden rounded-2xl border border-[#dce8d9] bg-white shadow-sm">
                <div class="bg-[#245b45] px-6 py-8 sm:px-8">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center">
                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-2xl bg-white/15 text-3xl font-bold text-white">
                            {{ strtoupper(substr($talent->name, 0, 1)) }}
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-[#d5e7d5]">
                                PROFIL MAHASISWA TALENTA
                            </p>
                            <h3 class="mt-2 text-2xl font-bold text-white">
                                {{ $talent->name }}
                            </h3>
                            <p class="mt-1 text-sm text-white/80">
                                {{ $talent->email }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="grid gap-5 p-6 sm:grid-cols-3 sm:px-8">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">NIM</p>
                        <p class="mt-2 font-semibold text-[#244638]">
                            {{ $profile->nim ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Program Studi</p>
                        <p class="mt-2 font-semibold text-[#244638]">
                            {{ $profile->program_studi ?? '-' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">Angkatan</p>
                        <p class="mt-2 font-semibold text-[#244638]">
                            {{ $profile->angkatan ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>

            {{-- INFORMASI PROFIL --}}
            <div class="rounded-2xl border border-[#e5eadf] bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-[#173f35]">
                    Informasi Profil
                </h3>
                <p class="mt-1 text-sm text-gray-400">
                    Ringkasan dan informasi profesional talenta.
                </p>

                <div class="mt-6 space-y-5">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                            Headline
                        </p>
                        <p class="mt-2 text-sm text-gray-700">
                            {{ $profile->headline ?? 'Belum diisi' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                            Tentang Saya
                        </p>
                        <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-gray-600">
                            {{ $profile->bio ?? 'Belum ada deskripsi profil.' }}
                        </p>
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                LinkedIn
                            </p>
                            @if($profile?->linkedin_url)
                                <a href="{{ $profile->linkedin_url }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="mt-2 inline-block break-all text-sm font-semibold text-[#477b57] hover:underline">
                                    {{ $profile->linkedin_url }}
                                </a>
                            @else
                                <p class="mt-2 text-sm text-gray-500">Belum diisi</p>
                            @endif
                        </div>

                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wider text-gray-400">
                                GitHub
                            </p>
                            @if($profile?->github_url)
                                <a href="{{ $profile->github_url }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="mt-2 inline-block break-all text-sm font-semibold text-[#477b57] hover:underline">
                                    {{ $profile->github_url }}
                                </a>
                            @else
                                <p class="mt-2 text-sm text-gray-500">Belum diisi</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- KOMPETENSI --}}
            <div class="rounded-2xl border border-[#e5eadf] bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-[#173f35]">
                    Kompetensi dan Keahlian
                </h3>
                <p class="mt-1 text-sm text-gray-400">
                    Daftar kemampuan yang dimiliki talenta.
                </p>

                <div class="mt-5 space-y-3">
                    @forelse($profile?->talentCompetencies ?? [] as $item)
                        <div class="rounded-xl border border-[#e5eadf] bg-[#fafbf7] p-4">
                            <div class="flex flex-col justify-between gap-2 sm:flex-row">
                                <div>
                                    <p class="font-semibold text-[#244638]">
                                        {{ $item->competency->nama_kompetensi ?? 'Kompetensi' }}
                                    </p>
                                    <p class="mt-1 text-xs text-gray-400">
                                        {{ $item->competency->kategori ?? 'Tanpa kategori' }}
                                    </p>
                                </div>

                                <span class="h-fit w-fit rounded-full bg-[#e7f4e7] px-3 py-1 text-xs font-semibold text-[#367247]">
                                    {{ $item->level ?? 'Belum ditentukan' }}
                                </span>
                            </div>

                            @if($item->keterangan)
                                <p class="mt-3 text-sm text-gray-500">
                                    {{ $item->keterangan }}
                                </p>
                            @endif
                        </div>
                    @empty
                        <p class="rounded-xl bg-[#fafbf7] p-5 text-center text-sm text-gray-400">
                            Belum ada kompetensi yang ditambahkan.
                        </p>
                    @endforelse
                </div>
            </div>

            {{-- PORTOFOLIO --}}
            <div class="rounded-2xl border border-[#e5eadf] bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-[#173f35]">
                    Portofolio dan Proyek
                </h3>
                <p class="mt-1 text-sm text-gray-400">
                    Kumpulan proyek dan hasil karya talenta.
                </p>

                <div class="mt-5 grid gap-4 md:grid-cols-2">
                    @forelse($profile?->portfolios ?? [] as $portfolio)
                        <div class="rounded-xl border border-[#e5eadf] bg-[#fafbf7] p-5">
                            <span class="text-xs font-semibold uppercase tracking-wider text-[#77947a]">
                                {{ $portfolio->kategori ?? 'Portofolio' }}
                            </span>

                            <h4 class="mt-2 font-bold text-[#244638]">
                                {{ $portfolio->judul }}
                            </h4>

                            <p class="mt-2 text-sm leading-relaxed text-gray-500">
                                {{ $portfolio->deskripsi ?? 'Tidak ada deskripsi.' }}
                            </p>

                            @if($portfolio->tahun_pengerjaan)
                                <p class="mt-3 text-xs text-gray-400">
                                    Tahun: {{ $portfolio->tahun_pengerjaan }}
                                </p>
                            @endif

                            @if($portfolio->teknologi)
                                <p class="mt-2 text-xs text-gray-500">
                                    Teknologi: {{ $portfolio->teknologi }}
                                </p>
                            @endif

                            @if($portfolio->link_proyek)
                                <a href="{{ $portfolio->link_proyek }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="mt-4 inline-block text-sm font-semibold text-[#477b57] hover:underline">
                                    Lihat Proyek →
                                </a>
                            @endif
                        </div>
                    @empty
                        <p class="rounded-xl bg-[#fafbf7] p-5 text-center text-sm text-gray-400 md:col-span-2">
                            Belum ada portofolio yang ditambahkan.
                        </p>
                    @endforelse
                </div>
            </div>

            {{-- SERTIFIKASI --}}
            <div class="rounded-2xl border border-[#e5eadf] bg-white p-6 shadow-sm">
                <h3 class="text-lg font-bold text-[#173f35]">
                    Sertifikasi
                </h3>
                <p class="mt-1 text-sm text-gray-400">
                    Daftar sertifikat dan pencapaian talenta.
                </p>

                <div class="mt-5 space-y-3">
                    @forelse($profile?->certifications ?? [] as $certification)
                        <div class="rounded-xl border border-[#e5eadf] bg-[#fafbf7] p-5">
                            <h4 class="font-bold text-[#244638]">
                                {{ $certification->nama_sertifikat }}
                            </h4>

                            <p class="mt-1 text-sm text-gray-500">
                                Penerbit: {{ $certification->penerbit ?? '-' }}
                            </p>

                            <div class="mt-3 grid gap-2 text-xs text-gray-400 sm:grid-cols-2">
                                <p>
                                    Tanggal terbit:
                                    {{ $certification->tanggal_terbit?->format('d M Y') ?? '-' }}
                                </p>

                                <p>
                                    Tanggal kedaluwarsa:
                                    {{ $certification->tanggal_kedaluwarsa?->format('d M Y') ?? '-' }}
                                </p>
                            </div>

                            @if($certification->credential_id)
                                <p class="mt-2 text-xs text-gray-500">
                                    Credential ID: {{ $certification->credential_id }}
                                </p>
                            @endif

                            @if($certification->credential_url)
                                <a href="{{ $certification->credential_url }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="mt-3 inline-block text-sm font-semibold text-[#477b57] hover:underline">
                                    Verifikasi Sertifikat →
                                </a>
                            @endif
                        </div>
                    @empty
                        <p class="rounded-xl bg-[#fafbf7] p-5 text-center text-sm text-gray-400">
                            Belum ada sertifikasi yang ditambahkan.
                        </p>
                    @endforelse
                </div>
            </div>

            {{-- FOOTER --}}
            <div class="rounded-2xl border border-[#dce8d9] bg-[#edf4e8] p-5">
                <p class="text-sm font-bold text-[#315c3e]">
                    Informasi Pengelolaan Data
                </p>
                <p class="mt-1 text-sm leading-relaxed text-[#607966]">
                    Halaman ini menampilkan informasi profil, kompetensi,
                    portofolio, dan sertifikasi yang telah dimasukkan oleh talenta.
                </p>
            </div>

            <div class="pb-4">
                <a href="{{ route('admin.talents.index') }}"
                   class="inline-flex rounded-xl border border-[#dce5d8] bg-white px-5 py-3 text-sm font-semibold text-[#45634f] transition hover:bg-[#f3f7ef]">
                    Kembali ke Daftar Talenta
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
