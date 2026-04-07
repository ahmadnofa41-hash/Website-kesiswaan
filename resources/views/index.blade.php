<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Sistem Informasi Kesiswaan SMK Bakti Nusantara 666">
    <meta name="author" content="SMK Bakti Nusantara 666">
    <title>Sistem Informasi Kesiswaan | SMK Bakti Nusantara 666</title>
    
    <!-- Vite Tailwind -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- AlpineJS for animations and tabs -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-slate-50 text-slate-800 antialiased selection:bg-indigo-100 selection:text-indigo-900">

  <!-- Header -->
  @include('partials.header')

  <!-- Hero Section -->
  <main>
    <div id="top" class="relative isolate pt-24 pb-14 sm:pt-32 sm:pb-24 overflow-hidden">
      <!-- Background Decorations -->
      <div class="absolute inset-x-0 -top-40 -z-10 transform-gpu overflow-hidden blur-3xl sm:-top-80" aria-hidden="true">
        <div class="relative left-[calc(50%-11rem)] aspect-[1155/678] w-[36.125rem] -translate-x-1/2 rotate-[30deg] bg-gradient-to-tr from-[#ff80b5] to-[#9089fc] opacity-20 sm:left-[calc(50%-30rem)] sm:w-[72.1875rem]" style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)"></div>
      </div>

      <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center">
          <h1 class="text-4xl font-extrabold tracking-tight text-slate-900 sm:text-6xl text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">Catatan Prestasi & Pelanggaran</h1>
          <p class="mt-6 text-lg leading-8 text-slate-600">Sistem informasi untuk memantau aktivitas, mencatat prestasi gemilang, serta menangani pelanggaran kedisiplinan siswa-siswi SMK Bakti Nusantara 666 secara transparan dan akurat.</p>
          <div class="mt-10 flex items-center justify-center gap-x-6">
            <a href="{{ route('login') }}" class="rounded-full bg-indigo-600 px-8 py-3.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-all hover:scale-105 duration-200">Login Dashboard</a>
            <a href="#informasi" class="text-sm font-semibold leading-6 text-slate-900 flex items-center gap-2 hover:text-indigo-600 transition-colors">Pelajari lebih lanjut <span aria-hidden="true">→</span></a>
          </div>
        </div>
      </div>
    </div>

    <!-- Stats Section -->
    <div id="statistik" class="bg-white py-24 sm:py-32">
      <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-2xl lg:max-w-none">
          <div class="text-center mb-16">
            <h2 class="text-base font-semibold leading-7 text-indigo-600">Statistik Utama</h2>
            <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Data Kesiswaan Real-time</p>
          </div>
          <dl class="mt-16 grid grid-cols-1 gap-0.5 overflow-hidden rounded-2xl text-center sm:grid-cols-3 bg-slate-200">
            <div class="flex flex-col bg-white p-8">
              <dt class="text-sm font-semibold leading-6 text-slate-600 hover:text-indigo-600 transition-colors">Total Siswa Aktif</dt>
              <dd class="order-first text-5xl font-extrabold tracking-tight text-indigo-600 mb-2">{{ $totalSiswa ?? '0' }}</dd>
            </div>
            <div class="flex flex-col bg-white p-8">
              <dt class="text-sm font-semibold leading-6 text-slate-600 hover:text-green-600 transition-colors">Siswa Berprestasi</dt>
              <dd class="order-first text-5xl font-extrabold tracking-tight text-green-500 mb-2">{{ $persentaseSiswaBerprestasi ?? '0' }}%</dd>
            </div>
            <div class="flex flex-col bg-white p-8">
              <dt class="text-sm font-semibold leading-6 text-slate-600 hover:text-teal-600 transition-colors">Tanpa Pelanggaran</dt>
              <dd class="order-first text-5xl font-extrabold tracking-tight text-teal-500 mb-2">{{ $persentaseSiswaBaik ?? '0' }}%</dd>
            </div>
          </dl>
        </div>
      </div>
    </div>

    <!-- Information / Services Tabs -->
    <div id="informasi" class="py-24 sm:py-32 bg-slate-50" x-data="{ activeTab: 'pelanggaran' }">
      <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center mb-16">
          <h2 class="text-base font-semibold leading-7 text-indigo-600">Informasi Kesiswaan</h2>
          <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Akses Data Terpadu</p>
        </div>

        <div class="flex flex-col md:flex-row gap-8">
          <!-- Sidebar / Tabs Menu -->
          <div class="w-full md:w-1/4">
            <nav class="flex flex-col space-y-2">
              <button @click="activeTab = 'pelanggaran'" :class="{'bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-700/10': activeTab === 'pelanggaran', 'text-slate-600 hover:bg-slate-100 hover:text-slate-900': activeTab !== 'pelanggaran'}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-all text-left">
                <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                Jenis Pelanggaran
              </button>
              <button @click="activeTab = 'kelas'" :class="{'bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-700/10': activeTab === 'kelas', 'text-slate-600 hover:bg-slate-100 hover:text-slate-900': activeTab !== 'kelas'}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-all text-left">
                <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21" /></svg>
                Daftar Kelas
              </button>
              <button @click="activeTab = 'bimbingan'" :class="{'bg-indigo-50 text-indigo-700 ring-1 ring-inset ring-indigo-700/10': activeTab === 'bimbingan', 'text-slate-600 hover:bg-slate-100 hover:text-slate-900': activeTab !== 'bimbingan'}" class="flex items-center gap-3 px-4 py-3 text-sm font-medium rounded-lg transition-all text-left">
                <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                Bimbingan Konseling
              </button>
            </nav>
          </div>

          <!-- Content Area -->
          <div class="w-full md:w-3/4 bg-white rounded-2xl shadow-sm border border-slate-200 p-6 sm:p-8">
            <!-- Pelanggaran Tab -->
            <div x-show="activeTab === 'pelanggaran'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                <h3 class="text-xl font-bold text-slate-900 mb-2">Daftar Jenis Pelanggaran</h3>
                <p class="text-sm text-slate-500 mb-6">Berikut adalah daftar jenis pelanggaran yang diatur dan berlaku di SMK Bakti Nusantara 666 beserta dengan bobot poinnya.</p>
                <div class="overflow-hidden rounded-xl border border-slate-200 shadow-sm">
                  <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                      <thead class="bg-slate-50">
                        <tr>
                          <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-slate-900 sm:pl-6 w-16">No</th>
                          <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Jenis Pelanggaran</th>
                          <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Kategori</th>
                          <th scope="col" class="px-3 py-3.5 text-center text-sm font-semibold text-slate-900 w-24">Poin</th>
                        </tr>
                      </thead>
                      <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse($jenisPelanggaran ?? [] as $index => $jp)
                        <tr class="hover:bg-slate-50 transition-colors">
                          <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-slate-900 sm:pl-6">{{ $index + 1 }}</td>
                          <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-600">{{ $jp->nama_pelanggaran }}</td>
                          <td class="whitespace-nowrap px-3 py-4 text-sm">
                            <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium {{ strtolower($jp->kategori) == 'berat' ? 'bg-red-50 text-red-700 ring-1 ring-inset ring-red-600/10' : (strtolower($jp->kategori) == 'sedang' ? 'bg-yellow-50 text-yellow-800 ring-1 ring-inset ring-yellow-600/20' : 'bg-green-50 text-green-700 ring-1 ring-inset ring-green-600/20') }}">
                                {{ $jp->kategori }}
                            </span>
                          </td>
                          <td class="whitespace-nowrap px-3 py-4 text-sm font-bold text-slate-900 text-center">{{ $jp->poin }}</td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="4" class="py-10 text-center text-sm text-slate-500">Belum ada data pelanggaran.</td>
                        </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>
                </div>
            </div>

            <!-- Kelas Tab -->
            <div x-show="activeTab === 'kelas'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0" style="display: none;">
                <h3 class="text-xl font-bold text-slate-900 mb-2">Daftar Kelas</h3>
                <p class="text-sm text-slate-500 mb-6">Berikut adalah daftar kelas beserta penjurusan yang ada di SMK Bakti Nusantara 666.</p>
                <div class="overflow-hidden rounded-xl border border-slate-200 shadow-sm">
                  <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                      <thead class="bg-slate-50">
                        <tr>
                          <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-slate-900 sm:pl-6 w-16">No</th>
                          <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Nama Kelas</th>
                          <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Jurusan</th>
                        </tr>
                      </thead>
                      <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse($kelas ?? [] as $index => $k)
                        <tr class="hover:bg-slate-50 transition-colors">
                          <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-slate-900 sm:pl-6">{{ $index + 1 }}</td>
                          <td class="whitespace-nowrap px-3 py-4 text-sm font-medium text-indigo-600">{{ $k->nama_kelas }}</td>
                          <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-600">{{ $k->jurusan }}</td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="3" class="py-10 text-center text-sm text-slate-500">Belum ada data kelas.</td>
                        </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>
                </div>
            </div>

            <!-- Bimbingan Tab -->
            <div x-show="activeTab === 'bimbingan'" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0" style="display: none;">
                <h3 class="text-xl font-bold text-slate-900 mb-2">Rekapitulasi Bimbingan Konseling</h3>
                <p class="text-sm text-slate-500 mb-6">Daftar riwayat bimbingan konseling yang telah dilaksanakan.</p>
                <div class="overflow-hidden rounded-xl border border-slate-200 shadow-sm">
                  <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                      <thead class="bg-slate-50">
                        <tr>
                          <th scope="col" class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-slate-900 sm:pl-6 w-16">No</th>
                          <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Nama Siswa</th>
                          <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Tanggal BK</th>
                          <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-slate-900">Status</th>
                        </tr>
                      </thead>
                      <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse($bimbingan ?? [] as $index => $b)
                        <tr class="hover:bg-slate-50 transition-colors">
                          <td class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-slate-900 sm:pl-6">{{ $index + 1 }}</td>
                          <td class="whitespace-nowrap px-3 py-4 text-sm font-medium text-slate-900">{{ $b->siswa->nama_siswa ?? '-' }}</td>
                          <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-600">{{ $b->created_at->format('d/m/Y') }}</td>
                          <td class="whitespace-nowrap px-3 py-4 text-sm text-slate-600">
                            <span class="inline-flex items-center rounded-md px-2 py-1 text-xs font-medium {{ strtolower($b->status) == 'selesai' ? 'bg-green-50 text-green-700 ring-1 ring-inset ring-green-600/20' : 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-700/10' }}">
                                {{ $b->status }}
                            </span>
                          </td>
                        </tr>
                        @empty
                        <tr>
                          <td colspan="4" class="py-10 text-center text-sm text-slate-500">Belum ada data bimbingan konseling.</td>
                        </tr>
                        @endforelse
                      </tbody>
                    </table>
                  </div>
                </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Grafik Section / Timeline style -->
    <div id="grafik" class="bg-white py-24 sm:py-32">
      <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="mx-auto max-w-2xl text-center mb-16">
          <h2 class="text-base font-semibold leading-7 text-indigo-600">Grafik Trend</h2>
          <p class="mt-2 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Data Pelanggaran Per Semester</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
          @forelse($pelanggaranPerSemester ?? [] as $data)
            <div class="relative overflow-hidden group rounded-2xl bg-white border border-slate-200 shadow-sm hover:shadow-lg transition-all duration-300">
              <div class="h-32 bg-gradient-to-r from-indigo-500 to-purple-600 flex items-center justify-center relative overflow-hidden">
                <div class="absolute inset-0 bg-white/10 group-hover:bg-transparent transition-colors"></div>
                <div class="relative z-10 text-center">
                  <span class="text-4xl font-black text-white block">{{ $data->total_pelanggaran }}</span>
                  <span class="text-indigo-100 text-sm font-medium uppercase tracking-wider">Kasus</span>
                </div>
              </div>
              <div class="px-6 py-5">
                <h3 class="text-lg font-bold text-slate-900">{{ $data->tahun_ajaran }}</h3>
                <p class="text-sm text-slate-500 mt-1 flex items-center gap-2">
                  <svg class="w-4 h-4 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                  Semester {{ $data->semester }}
                </p>
              </div>
            </div>
          @empty
            <div class="col-span-full">
              <div class="rounded-2xl border-2 border-dashed border-slate-300 p-12 text-center">
                <svg class="mx-auto h-12 w-12 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                <h3 class="mt-2 text-sm font-semibold text-slate-900">Belum Ada Data</h3>
                <p class="mt-1 text-sm text-slate-500">Sistem belum mencatat adanya pelanggaran untuk ditampilkan pada grafik ini.</p>
              </div>
            </div>
          @endforelse
        </div>
      </div>
    </div>

    <!-- Contact section -->
    <div id="contact" class="bg-slate-50 py-24 sm:py-32 relative isolate">
        <!-- Background Decor -->
        <div class="absolute inset-x-0 top-[-10rem] -z-10 transform-gpu overflow-hidden blur-3xl sm:top-[-20rem]" aria-hidden="true">
            <div class="relative left-1/2 -z-10 aspect-[1155/678] w-[36.125rem] max-w-none -translate-x-1/2 rotate-[30deg] bg-gradient-to-tr from-[#9089fc] to-[#ff80b5] opacity-20 sm:left-[calc(50%-40rem)] sm:w-[72.1875rem]" style="clip-path: polygon(74.1% 44.1%, 100% 61.6%, 97.5% 26.9%, 85.5% 0.1%, 80.7% 2%, 72.5% 32.5%, 60.2% 62.4%, 52.4% 68.1%, 47.5% 58.3%, 45.2% 34.5%, 27.5% 76.7%, 0.1% 64.9%, 17.9% 100%, 27.6% 76.8%, 76.1% 97.7%, 74.1% 44.1%)"></div>
        </div>

      <div class="mx-auto max-w-7xl px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">Hubungi Kami</h2>
                <p class="mt-4 text-lg leading-8 text-slate-600">Pastikan informasi Anda valid. Tim kesiswaan kami akan membalas pesan ke alamat email yang Anda berikan.</p>
                <dl class="mt-8 space-y-6 text-base leading-7 text-slate-600">
                    <div class="flex gap-x-4 items-center">
                        <dt class="flex-none">
                            <span class="sr-only">Alamat</span>
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-50">
                                <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z" /></svg>
                            </div>
                        </dt>
                        <dd>Jakarta, Indonesia<br>SMK Bakti Nusantara 666</dd>
                    </div>
                    <div class="flex gap-x-4 items-center">
                        <dt class="flex-none">
                            <span class="sr-only">Telepon</span>
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-50">
                                <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-2.896-1.596-5.265-3.965-6.861-6.861l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z" /></svg>
                            </div>
                        </dt>
                        <dd><a class="hover:text-slate-900" href="tel:+6221123456">(021) 123-4567</a></dd>
                    </div>
                    <div class="flex gap-x-4 items-center">
                        <dt class="flex-none">
                            <span class="sr-only">Email</span>
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-50">
                                <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                            </div>
                        </dt>
                        <dd><a class="hover:text-slate-900" href="mailto:info@smkbn666.sch.id">info@smkbn666.sch.id</a></dd>
                    </div>
                </dl>
            </div>
            
            <form action="#" method="POST" class="bg-white px-8 py-10 rounded-2xl shadow-sm border border-slate-200">
                <div class="space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-semibold leading-6 text-slate-900">Nama Lengkap</label>
                        <div class="mt-2">
                            <input type="text" name="name" id="name" autocomplete="name" required class="form-input">
                        </div>
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-semibold leading-6 text-slate-900">Alamat Email</label>
                        <div class="mt-2">
                            <input type="email" name="email" id="email" autocomplete="email" required class="form-input">
                        </div>
                    </div>
                    <div>
                        <label for="message" class="block text-sm font-semibold leading-6 text-slate-900">Pesan Anda</label>
                        <div class="mt-2">
                            <textarea name="message" id="message" rows="4" required class="form-input"></textarea>
                        </div>
                    </div>
                </div>
                <div class="mt-8">
                    <button type="submit" class="block w-full rounded-md bg-indigo-600 px-3.5 py-3.5 text-center text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600 transition-colors">Kirim Pesan Sekarang</button>
                </div>
            </form>
        </div>
      </div>
    </div>
  </main>

  <!-- Footer -->
  @include('partials.footer')

</body>
</html>