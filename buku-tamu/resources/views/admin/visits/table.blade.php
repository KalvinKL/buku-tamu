<div class="table-wrap">
    <table class="data-table">
        <thead><tr><th>Pengunjung</th><th>Instansi</th><th>Keperluan</th><th>Tanggal kunjungan</th><th></th></tr></thead>
        <tbody>
            @forelse ($visits as $visit)
                <tr>
                    <td><strong>{{ $visit->name }}</strong></td>
                    <td>{{ $visit->organization }}</td>
                    <td>{{ $visit->purpose }}</td>
                    <td>{{ $visit->created_at->translatedFormat('d M Y, H:i') }}</td>
                    <td class="table-actions"><a href="{{ route('admin.visits.show', $visit) }}">Detail</a></td>
                </tr>
            @empty
                <tr><td class="table-empty" colspan="5">Belum ada data kunjungan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
