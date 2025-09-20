<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Surat (Admin)
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                <div><strong>No. Surat:</strong> {{ $mail->no_surat }}</div>
                <div><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($mail->tgl_surat)->format('d/m/Y') }}</div>
                <div><strong>Jenis:</strong> {{ $mail->type == 'in' ? 'Masuk' : 'Keluar' }}</div>
                <div><strong>Pengirim:</strong> {{ $mail->pengirim }}</div>
                <div><strong>Penerima:</strong> {{ $mail->penerima }}</div>
                <div><strong>Perihal:</strong> {{ $mail->perihal }}</div>
                @if ($mail->file_path)
                    <div class="mt-4">
                        <strong>Lampiran:</strong>
                        <object data="{{ Storage::url($mail->file_path) }}" type="application/pdf" width="100%"
                            height="500px">
                            PDF preview tidak tersedia.
                            <a href="{{ Storage::url($mail->file_path) }}" target="_blank">Download PDF</a>
                        </object>
                    </div>
                @endif
                <div><strong>Status:</strong> {{ ucfirst($mail->status) }}</div>
            </div>

            <div class="mt-4 flex space-x-2">
                <a href="{{ route('admin.mails.index') }}"
                    class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Kembali</a>
                @if ($mail->status === 'submitted')
                    <form action="{{ route('admin.mails.archive', $mail) }}" method="POST">
                        @csrf
                        <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded hover:bg-yellow-700">
                            Arsipkan
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
