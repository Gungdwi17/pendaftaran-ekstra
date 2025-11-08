@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-purple-900 flex items-center gap-2">
            <span class="inline-flex items-center justify-center w-10 h-10 bg-white/40 rounded-xl text-purple-700 shadow">
                <i class="fas fa-user-graduate"></i>
            </span>
            Dashboard Siswa
        </h2>
        <p class="text-purple-600 mt-2">Selamat datang, {{ auth()->user()->name }}!</p>
    </div>

    @if (session('success'))
        <div class="bg-purple-100 border border-purple-200 text-purple-800 px-4 py-3 rounded-lg mb-6 shadow-sm">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        </div>
    @endif

    <div class="grid md:grid-cols-2 gap-6 mb-8">
        <!-- Form Pendaftaran -->
        <div class="bg-white/85 backdrop-blur rounded-xl shadow-lg p-6 border border-purple-100">
            <h3 class="text-xl font-bold text-purple-900 mb-4 flex items-center gap-2">
                <span class="inline-flex items-center justify-center w-9 h-9 bg-purple-100 text-purple-600 rounded-lg">
                    <i class="fas fa-plus-circle"></i>
                </span>
                Daftar Ekstrakurikuler Baru
            </h3>
            
            <form method="POST" action="{{ route('siswa.daftar') }}">
                @csrf
                
                <div class="mb-4">
                    <label for="ekstrakurikuler" class="block text-purple-800 font-semibold mb-2">
                        <i class="fas fa-running mr-2"></i>Pilih Ekstrakurikuler
                    </label>
                    <select id="ekstrakurikuler" name="ekstrakurikuler" required
                            class="w-full px-4 py-3 border border-purple-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition duration-200">
                        <option value="">-- Pilih Ekstrakurikuler --</option>
                        <option value="Pramuka">Pramuka</option>
                        <option value="PMR">PMR (Palang Merah Remaja)</option>
                        <option value="Paskibra">Paskibra</option>
                        <option value="Basket">Basket</option>
                        <option value="Futsal">Futsal</option>
                        <option value="Voli">Voli</option>
                        <option value="Badminton">Badminton</option>
                        <option value="Taekwondo">Taekwondo</option>
                        <option value="Karate">Karate</option>
                        <option value="Teater">Teater</option>
                        <option value="Musik">Musik</option>
                        <option value="Tari">Tari</option>
                        <option value="Paduan Suara">Paduan Suara</option>
                        <option value="Fotografi">Fotografi</option>
                        <option value="Jurnalistik">Jurnalistik</option>
                        <option value="Robotika">Robotika</option>
                        <option value="English Club">English Club</option>
                        <option value="Science Club">Science Club</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label for="alasan" class="block text-purple-800 font-semibold mb-2">
                        <i class="fas fa-comment mr-2"></i>Alasan Mendaftar (Opsional)
                    </label>
                    <textarea id="alasan" name="alasan" rows="4"
                              class="w-full px-4 py-3 border border-purple-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 transition duration-200"
                              placeholder="Tuliskan alasan Anda mendaftar ekstrakurikuler ini..."></textarea>
                </div>

                <button type="submit" 
                        class="w-full bg-gradient-to-r from-purple-600 to-indigo-500 hover:from-purple-500 hover:to-indigo-400 text-white font-semibold py-3 px-6 rounded-xl shadow-lg transition duration-200">
                    <i class="fas fa-paper-plane mr-2"></i>Daftar Sekarang
                </button>
            </form>
        </div>

        <!-- Info Profil -->
        <div class="bg-gradient-to-br from-purple-600 via-purple-500 to-indigo-500 rounded-xl shadow-lg p-6 text-white border border-white/20">
            <h3 class="text-xl font-bold mb-4">
                <i class="fas fa-id-card mr-2"></i>Profil Siswa
            </h3>
            
            <div class="space-y-3">
                <div class="flex items-center">
                    <i class="fas fa-user w-6"></i>
                    <div>
                        <div class="text-sm opacity-90">Nama</div>
                        <div class="font-semibold">{{ auth()->user()->name }}</div>
                    </div>
                </div>
                
                <div class="flex items-center">
                    <i class="fas fa-envelope w-6"></i>
                    <div>
                        <div class="text-sm opacity-90">Email</div>
                        <div class="font-semibold">{{ auth()->user()->email }}</div>
                    </div>
                </div>
                
                <div class="flex items-center">
                    <i class="fas fa-id-badge w-6"></i>
                    <div>
                        <div class="text-sm opacity-90">NIS</div>
                        <div class="font-semibold">{{ auth()->user()->nis ?? '-' }}</div>
                    </div>
                </div>
                
                <div class="flex items-center">
                    <i class="fas fa-school w-6"></i>
                    <div>
                        <div class="text-sm opacity-90">Kelas</div>
                        <div class="font-semibold">{{ auth()->user()->kelas ?? '-' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Riwayat Pendaftaran -->
    <div class="bg-white/85 backdrop-blur rounded-xl shadow-lg p-6 border border-purple-100">
        <h3 class="text-xl font-bold text-purple-900 mb-4 flex items-center gap-2">
            <span class="inline-flex items-center justify-center w-9 h-9 bg-purple-100 text-purple-600 rounded-lg">
                <i class="fas fa-history"></i>
            </span>
            Riwayat Pendaftaran
        </h3>

        @if ($pendaftaran->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-purple-100">
                    <thead class="bg-gradient-to-r from-purple-50 to-white">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Ekstrakurikuler</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Alasan</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white/60 divide-y divide-purple-50">
                        @foreach ($pendaftaran as $item)
                            <tr class="hover:bg-purple-50/60 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-3 py-1 text-sm font-semibold rounded-full bg-purple-100 text-purple-800">
                                        {{ $item->ekstrakurikuler }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900 max-w-xs truncate">
                                        {{ $item->alasan ?? '-' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($item->status === 'pending')
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            <i class="fas fa-clock mr-1"></i>Pending
                                        </span>
                                    @elseif ($item->status === 'terverifikasi')
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            <i class="fas fa-check-circle mr-1"></i>Terverifikasi
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                            <i class="fas fa-times-circle mr-1"></i>Ditolak
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $item->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-6 py-4">
                                    @if ($item->status === 'ditolak' && $item->catatan_guru)
                                        <div class="text-sm text-red-600">
                                            <i class="fas fa-info-circle mr-1"></i>
                                            {{ $item->catatan_guru }}
                                        </div>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-8 text-purple-500">
                <i class="fas fa-inbox text-4xl mb-2"></i>
                <p>Belum ada riwayat pendaftaran</p>
                <p class="text-sm mt-1">Daftar ekstrakurikuler sekarang untuk memulai!</p>
            </div>
        @endif
    </div>
</div>
@endsection
