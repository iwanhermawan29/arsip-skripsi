<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Surat
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form id="mail-form-edit" action="{{ route('pegawai.mails.update', $mail) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf @method('PUT')

                    <div class="mb-4">
                        <label class="block font-medium">Tipe Surat</label>
                        <select name="type" class="w-full border px-2 py-1">
                            <option value="in" {{ $mail->type == 'in' ? 'selected' : '' }}>Masuk</option>
                            <option value="out" {{ $mail->type == 'out' ? 'selected' : '' }}>Keluar</option>
                        </select>
                        @error('type')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Tanggal Surat</label>
                        <input type="date" name="tgl_surat" value="{{ old('tgl_surat', $mail->tgl_surat) }}"
                            class="w-full border px-2 py-1" />
                        @error('tgl_surat')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Perihal</label>
                        <input type="text" name="perihal" value="{{ old('perihal', $mail->perihal) }}"
                            class="w-full border px-2 py-1" />
                        @error('perihal')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Pengirim</label>
                        <input type="text" name="pengirim" value="{{ old('pengirim', $mail->pengirim) }}"
                            class="w-full border px-2 py-1" />
                        @error('pengirim')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Penerima</label>
                        <input type="text" name="penerima" value="{{ old('penerima', $mail->penerima) }}"
                            class="w-full border px-2 py-1" />
                        @error('penerima')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Keterangan</label>
                        <textarea name="keterangan" class="w-full border px-2 py-1">{{ old('keterangan', $mail->keterangan) }}</textarea>
                        @error('keterangan')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Lampiran (PDF)</label>
                        <input type="file" name="file_path" accept="application/pdf" class="w-full" />
                        @error('file_path')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                        @if ($mail->file_path)
                            <p class="mt-2">
                                File saat ini:
                                <a href="{{ Storage::url($mail->file_path) }}" class="text-blue-600 underline"
                                    target="_blank">
                                    Download PDF
                                </a>
                            </p>
                        @endif
                    </div>

                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('pegawai.mails.index') }}"
                            class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Batal</a>
                        <button type="submit"
                            class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Update</button>
                    </div>
                </form>

                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                    @if ($errors->any())
                        Swal.fire({
                            icon: 'error',
                            title: 'Validasi Gagal',
                            html: "{!! implode('<br>', $errors->all()) !!}"
                        });
                    @endif
                    document.getElementById('mail-form-edit').addEventListener('submit', function(e) {
                        const required = ['tgl_surat', 'perihal'];
                        const missing = required.filter(f => !document.querySelector(`[name="${f}"]`).value.trim());
                        if (missing.length) {
                            e.preventDefault();
                            Swal.fire({
                                icon: 'error',
                                title: 'Oops...',
                                text: 'Kolom kosong: ' + missing.join(', ')
                            });
                        }
                    });
                </script>
            </div>
        </div>
    </div>
</x-app-layout>
