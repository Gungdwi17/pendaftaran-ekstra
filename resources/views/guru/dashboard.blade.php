@extends('layouts.app')

@section('title', 'Dashboard Guru')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-purple-900 flex items-center gap-2">
            <span class="inline-flex items-center justify-center w-10 h-10 bg-white/40 rounded-xl text-purple-700 shadow">
                <i class="fas fa-clipboard-list"></i>
            </span>
            Daftar Pendaftaran Ekstrakurikuler
        </h2>
        <p class="text-purple-600 mt-2">Kelola dan verifikasi pendaftaran siswa</p>
    </div>

    @if (session('success'))
        <div class="bg-purple-100 border border-purple-200 text-purple-800 px-4 py-3 rounded-lg mb-6 shadow-sm">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
        </div>
    @endif

    <!-- Filter Status -->
    <div class="bg-white/80 backdrop-blur rounded-xl shadow-lg p-6 mb-6 border border-purple-100">
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('guru.dashboard', ['status' => 'all']) }}" 
               class="px-4 py-2 rounded-lg font-semibold transition duration-200 {{ $status === 'all' ? 'bg-gradient-to-r from-purple-600 to-indigo-500 text-white shadow-lg' : 'bg-purple-100 text-purple-700 hover:bg-purple-200' }}">
                <i class="fas fa-list mr-2"></i>Semua
            </a>
            <a href="{{ route('guru.dashboard', ['status' => 'pending']) }}" 
               class="px-4 py-2 rounded-lg font-semibold transition duration-200 {{ $status === 'pending' ? 'bg-yellow-500 text-white shadow-lg' : 'bg-yellow-100 text-yellow-700 hover:bg-yellow-200' }}">
                <i class="fas fa-clock mr-2"></i>Pending
            </a>
            <a href="{{ route('guru.dashboard', ['status' => 'terverifikasi']) }}" 
               class="px-4 py-2 rounded-lg font-semibold transition duration-200 {{ $status === 'terverifikasi' ? 'bg-green-500 text-white shadow-lg' : 'bg-green-100 text-green-700 hover:bg-green-200' }}">
                <i class="fas fa-check-circle mr-2"></i>Terverifikasi
            </a>
            <a href="{{ route('guru.dashboard', ['status' => 'ditolak']) }}" 
               class="px-4 py-2 rounded-lg font-semibold transition duration-200 {{ $status === 'ditolak' ? 'bg-red-500 text-white shadow-lg' : 'bg-red-100 text-red-700 hover:bg-red-200' }}">
                <i class="fas fa-times-circle mr-2"></i>Ditolak
            </a>
        </div>
    </div>

    <!-- Tabel Pendaftaran -->
    <div class="bg-white/85 backdrop-blur rounded-xl shadow-xl overflow-hidden border border-purple-100">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-purple-100">
                <thead class="bg-gradient-to-r from-purple-50 to-white">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Nama Siswa</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Kelas</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">NIS</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Ekstrakurikuler</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Alasan</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Tanggal</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold text-purple-700 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white/60 divide-y divide-purple-50">
                    @forelse ($pendaftaran as $item)
                        <tr class="hover:bg-purple-50/60 transition-colors">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-medium text-gray-900">{{ $item->nama }}</div>
                                <div class="text-sm text-gray-500">{{ $item->user->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full bg-purple-100 text-purple-800">
                                    {{ $item->kelas }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                {{ $item->user->nis ?? '-' }}
                            </td>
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
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                @if ($item->status === 'pending')
                                    <div class="flex gap-2">
                                        <form method="POST" action="{{ route('guru.verifikasi', $item->id) }}" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-400 hover:to-emerald-400 text-white px-3 py-1 rounded-lg text-xs transition duration-200 shadow-sm"
                                                    onclick="return confirm('Verifikasi pendaftaran ini?')">
                                                <i class="fas fa-check mr-1"></i>Terima
                                            </button>
                                        </form>
                                        
                                        <button onclick="showTolakModal({{ $item->id }})" 
                                                class="bg-gradient-to-r from-rose-500 to-rose-400 hover:from-rose-400 hover:to-rose-300 text-white px-3 py-1 rounded-lg text-xs transition duration-200 shadow-sm">
                                            <i class="fas fa-times mr-1"></i>Tolak
                                        </button>
                                    </div>
                                @else
                                    <form method="POST" action="{{ route('guru.delete', $item->id) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="bg-gray-500/90 hover:bg-gray-600 text-white px-3 py-1 rounded-lg text-xs transition duration-200"
                                                onclick="return confirm('Hapus data ini?')">
                                            <i class="fas fa-trash mr-1"></i>Hapus
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-8 text-center text-purple-500">
                                <i class="fas fa-inbox text-4xl mb-2"></i>
                                <p>Belum ada data pendaftaran</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="px-6 py-4 bg-purple-50/80">
            {{ $pendaftaran->links() }}
        </div>
    </div>
</div>

<!-- Modal Tolak Pendaftaran -->
<div id="tolakModal" class="hidden fixed inset-0 bg-purple-900/40 backdrop-blur-sm overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border border-purple-200 w-96 shadow-2xl rounded-xl bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-semibold text-purple-800 mb-4">Tolak Pendaftaran</h3>
            <form id="tolakForm" method="POST">
                @csrf
                <div class="mb-4">
                    <label for="catatan_guru" class="block text-sm font-medium text-purple-700 mb-2">
                        Catatan untuk Siswa:
                    </label>
                    <textarea id="catatan_guru" name="catatan_guru" rows="4" required
                              class="w-full px-3 py-2 border border-purple-200 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500"
                              placeholder="Tuliskan alasan penolakan..."></textarea>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="flex-1 bg-gradient-to-r from-rose-500 to-rose-400 hover:from-rose-400 hover:to-rose-300 text-white px-4 py-2 rounded-md transition duration-200">
                        Tolak
                    </button>
                    <button type="button" onclick="closeTolakModal()" class="flex-1 bg-purple-100 hover:bg-purple-200 text-purple-700 px-4 py-2 rounded-md transition duration-200">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function showTolakModal(id) {
        document.getElementById('tolakModal').classList.remove('hidden');
        document.getElementById('tolakForm').action = '/dashboard/guru/tolak/' + id;
    }

    function closeTolakModal() {
        document.getElementById('tolakModal').classList.add('hidden');
        document.getElementById('catatan_guru').value = '';
    }
</script>
@endpush
@endsection
