<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Surat Masuk (Admin)
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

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

                <table class="min-w-full mt-4 border">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="px-4 py-2 border">#</th>
                            <th class="px-4 py-2 border">No. Surat</th>
                            <th class="px-4 py-2 border">Jenis</th>
                            <th class="px-4 py-2 border">Tanggal</th>
                            <th class="px-4 py-2 border">Pengirim</th>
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
                                <td class="px-4 py-2 border">{{ $mail->pengirim }}</td>
                                <td class="px-4 py-2 border space-x-1">
                                    <a href="{{ route('admin.mails.show', $mail) }}"
                                        class="text-blue-600 hover:underline">
                                        Detail
                                    </a>
                                    <form action="{{ route('admin.mails.archive', $mail) }}" method="POST"
                                        class="inline">
                                        @csrf
                                        <button type="submit" class="text-yellow-600 hover:underline"
                                            onclick="return confirm('Arsipkan surat ini?')">
                                            Arsipkan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $mails->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
