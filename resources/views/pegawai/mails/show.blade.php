<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Surat
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6 space-y-4">
                <div><strong>No. Surat:</strong> {{ $mail->no_surat }}</div>
                <div><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($mail->tgl_surat)->format('d/m/Y') }}</div>
                <div><strong>Perihal:</strong> {{ $mail->perihal }}</div>
                <div><strong>Pengirim:</strong> {{ $mail->pengirim }}</div>
                <div><strong>Penerima:</strong> {{ $mail->penerima }}</div>
                <div><strong>Keterangan:</strong> {{ $mail->keterangan }}</div>
                @if ($mail->file_path)
                    <div class="mb-4">
                        <strong>Lampiran (Preview):</strong>
                        <div class="mt-2">
                            <object data="{{ Storage::url($mail->file_path) }}" type="application/pdf" width="100%"
                                height="600px">
                                <!-- Fallback jika browser tidak mendukung preview -->
                                PDF preview tidak tersedia.
                                <a href="{{ Storage::url($mail->file_path) }}" target="_blank">
                                    Download PDF
                                </a>
                            </object>
                        </div>
                    </div>
                @endif


                <div><strong>Status:</strong> {{ ucfirst($mail->status) }}</div>
                @if ($mail->archived_at)
                    <div><strong>Diarsipkan pada:</strong>
                        {{ \Carbon\Carbon::parse($mail->archived_at)->format('d/m/Y H:i') }}</div>
                @endif
            </div>

            <div class="mt-4 flex space-x-2">
                <a href="{{ route('pegawai.mails.index') }}"
                    class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Kembali</a>
                @if ($mail->status !== 'archived')
                    <form action="{{ route('pegawai.mails.destroy', $mail) }}" method="POST"
                        onsubmit="return confirm('Hapus surat ini?')">
                        @csrf @method('DELETE')
                        <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">Hapus</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
