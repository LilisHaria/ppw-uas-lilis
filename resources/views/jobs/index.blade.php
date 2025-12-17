<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Lowongan') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-4">
                        <p class="text-lg font-medium text-gray-700">Kelola lowongan kerja yang tersedia.</p>
                        
                        {{-- Form Pencarian --}}
                        <form action="{{ route('jobs.index') }}" method="GET" class="flex w-full gap-2 sm:w-auto">
                            <input type="search" name="search" value="{{ $search ?? '' }}" 
                                placeholder="Cari judul atau perusahaan"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                            <button type="submit"
                                class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                                Cari
                            </button>
                        </form>

                        <a href="{{ route('jobs.create') }}"
                            class="inline-flex items-center gap-2 rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold shadow transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2">
                            Tambah Lowongan
                        </a>
                    </div>

                    {{-- Hasil Pencarian --}}
                    @if(!empty($search))
                        <div class="mb-4 text-sm text-gray-600">
                            Menampilkan hasil pencarian untuk: <span class="font-semibold">"{{ $search }}"</span>
                        </div>
                    @endif
                    
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Judul</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Perusahaan</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Lokasi</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Gaji</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Logo</th>
                                    <th scope="col" class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                @forelse($jobs as $job)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $job->title }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $job->company }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $job->location }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">{{ $job->salary }}</td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            @if($job->logo)
                                                <img src="{{ asset('storage/' . $job->logo) }}"
                                                    alt="Logo {{ $job->company }}"
                                                    class="h-12 w-12 rounded object-cover" />
                                            @else
                                                <span class="text-xs text-gray-400">Tidak ada logo</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            <div class="flex items-center gap-2">
                                                <a href="{{ route('jobs.show', $job->id) }}"
                                                    class="inline-flex items-center rounded-md bg-yellow-500 px-3 py-1 text-xs font-semibold text-white transition hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2">
                                                    Show
                                                </a>
                                                @if(Auth::check() && Auth::user()->role === 'admin')
                                                    <a href="{{ route('applications.index', $job->id) }}"
                                                        class="inline-flex items-center rounded-md bg-yellow-500 px-3 py-1 text-xs font-semibold text-white transition hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2">
                                                        Daftar Pelamar
                                                    </a>
                                                    <a href="{{ route('jobs.edit', $job->id) }}"
                                                        class="inline-flex items-center rounded-md bg-yellow-500 px-3 py-1 text-xs font-semibold text-white transition hover:bg-yellow-600 focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:ring-offset-2">
                                                        Edit
                                                    </a>
                                                    <form action="{{ route('jobs.destroy', $job->id) }}" method="POST" onsubmit="return confirm('Hapus data?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="inline-flex items-center rounded-md bg-red-600 px-3 py-1 text-xs font-semibold text-white transition hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-600 focus:ring-offset-2">
                                                            Hapus
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="px-4 py-6 text-center text-sm text-gray-500">
                                            Belum ada lowongan yang tersedia.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        {{-- Pagination --}}
                        @if($jobs->hasPages())
                            <div class="mt-6">
                                {{ $jobs->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>