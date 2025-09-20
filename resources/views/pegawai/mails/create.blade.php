<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Buat Surat Baru
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form id="mail-form" action="{{ route('pegawai.mails.store') }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf

                    <div class="mb-4">
                        <label class="block font-medium">Tipe Surat</label>
                        <select name="type" class="w-full border px-2 py-1">
                            <option value="in" {{ old('type') == 'in' ? 'selected' : '' }}>Masuk</option>
                            <option value="out" {{ old('type') == 'out' ? 'selected' : '' }}>Keluar</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Tanggal Surat</label>
                        <input type="date" name="tgl_surat" value="{{ old('tgl_surat') }}"
                            class="w-full border px-2 py-1" />
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Perihal</label>
                        <input type="text" name="perihal" value="{{ old('perihal') }}"
                            class="w-full border px-2 py-1" />
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Pengirim</label>
                        <input type="text" name="pengirim" value="{{ old('pengirim') }}"
                            class="w-full border px-2 py-1" />
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Penerima</label>
                        <input type="text" name="penerima" value="{{ old('penerima') }}"
                            class="w-full border px-2 py-1" />
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Keterangan</label>
                        <textarea name="keterangan" class="w-full border px-2 py-1">{{ old('keterangan') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium">Lampiran (PDF)</label>
                        <input type="file" name="file_path" accept="application/pdf" class="w-full" />
                    </div>

                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('pegawai.mails.index') }}"
                            class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Batal</a>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Simpan</button>
                    </div>
                </form>

                <!-- Include SweetAlert2 and validation script directly -->
                <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
                <script>
                    // Server-side validation messages
                    @if ($errors->any())
                        Swal.fire({
                            icon: 'error',
                            title: 'Validasi Gagal',
                            html: "{!! implode('<br>', $errors->all()) !!}"
                        });
                    @endif

                    // Client-side validation
                    document.getElementById('mail-form').addEventListener('submit', function(e) {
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
