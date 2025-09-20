<h1>Daftar Arsip Surat</h1>
<table width="100%" border="1" cellspacing="0" cellpadding="4">
    <thead>
        <tr>
            <th>No.</th>
            <th>No. Surat</th>
            <th>Jenis</th>
            <th>Tanggal</th>
            <th>Perihal</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($mails as $mail)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $mail->no_surat }}</td>
                <td>{{ $mail->type == 'in' ? 'Masuk' : 'Keluar' }}</td>
                <td>{{ \Carbon\Carbon::parse($mail->tgl_surat)->format('d/m/Y') }}</td>
                <td>{{ $mail->perihal }}</td>
            </tr>
        @endforeach
    </tbody>
</table>
