<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Daftar Surat
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <!-- Notifikasi sukses -->
                @if (session('success'))
                    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                    <script>
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil',
                            text: '{{ session('success') }}'
                        });
                    </script>
                @endif

                <!-- Form filter -->
                <form method="GET" action="{{ route('pegawai.mails.index') }}"
                    class="mb-6 grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block font-medium">Jenis Surat</label>
                        <select name="type" class="w-full border px-2 py-1">
                            <option value="">Semua</option>
                            <option value="in" {{ request('type') == 'in' ? 'selected' : '' }}>Masuk</option>
                            <option value="out" {{ request('type') == 'out' ? 'selected' : '' }}>Keluar</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-medium">Dari Tanggal</label>
                        <input type="date" name="from" value="{{ request('from') }}"
                            class="w-full border px-2 py-1" />
                    </div>
                    <div>
                        <label class="block font-medium">Sampai Tanggal</label>
                        <input type="date" name="to" value="{{ request('to') }}"
                            class="w-full border px-2 py-1" />
                    </div>
                    <div class="flex items-end">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                            Filter
                        </button>
                    </div>
                </form>

                <!-- Tombol Buat Baru -->
                <a href="{{ route('pegawai.mails.create') }}"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    + Buat Surat Baru
                </a>

                <!-- Tabel -->
                <table class="min-w-full mt-4 border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 border">#</th>
                            <th class="px-4 py-2 border">No. Surat</th>
                            <th class="px-4 py-2 border">Jenis</th>
                            <th class="px-4 py-2 border">Tanggal</th>
                            <th class="px-4 py-2 border">Perihal</th>
                            <th class="px-4 py-2 border">Status</th>
                            <th class="px-4 py-2 border">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($mails as $mail)
                            <tr>
                                <td class="px-4 py-2 border">{{ $loop->iteration }}</td>
                                <td class="px-4 py-2 border">{{ $mail->no_surat }}</td>
                                <td class="px-4 py-2 border">{{ $mail->type == 'in' ? 'Masuk' : 'Keluar' }}</td>
                                <td class="px-4 py-2 border">
                                    {{ \Carbon\Carbon::parse($mail->tgl_surat)->format('d/m/Y') }}</td>
                                <td class="px-4 py-2 border">{{ Str::limit($mail->perihal, 40) }}</td>
                                <td class="px-4 py-2 border">{{ ucfirst($mail->status) }}</td>
                                <td class="px-4 py-2 border space-x-1">
                                    <a href="{{ route('pegawai.mails.show', $mail) }}"
                                        class="text-blue-600 hover:underline">Detail</a>
                                    <a href="{{ route('pegawai.mails.edit', $mail) }}"
                                        class="text-green-600 hover:underline">Edit</a>
                                    <form action="{{ route('pegawai.mails.destroy', $mail) }}" method="POST"
                                        class="inline" onsubmit="return confirm('Yakin mau hapus?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Pagination -->
                <div class="mt-4">
                    {{ $mails->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
