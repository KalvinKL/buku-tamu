@extends('layouts.admin')

@section('title', 'Detail kunjungan')
@section('section', 'Detail kunjungan')

@section('content')
<div class="page-heading">
    <div><h1>Detail kunjungan</h1><p>Informasi lengkap pengunjung.</p></div>
    <div class="heading-actions"><a class="button button-outline" href="{{ route('admin.visits.index') }}">← Kembali</a><a class="button button-primary" href="{{ route('admin.visits.edit', $visit) }}">Edit data</a></div>
</div>
<section class="panel detail-panel">
    <dl class="detail-list">
        <div><dt>Nama lengkap</dt><dd>{{ $visit->name }}</dd></div>
        <div><dt>Instansi / asal pengunjung</dt><dd>{{ $visit->organization }}</dd></div>
        <div><dt>Keperluan kunjungan</dt><dd>{{ $visit->purpose }}</dd></div>
        <div><dt>Pesan atau kesan</dt><dd>{{ $visit->message ?: 'Tidak ada pesan.' }}</dd></div>
        <div><dt>Tanggal dan waktu kunjungan</dt><dd>{{ $visit->created_at->translatedFormat('l, d F Y, H:i') }}</dd></div>
    </dl>
    <form method="post" action="{{ route('admin.visits.destroy', $visit) }}" onsubmit="return confirm('Hapus data kunjungan ini?')">
        @csrf
        @method('DELETE')
        <button class="button button-danger" type="submit">Hapus kunjungan</button>
    </form>
</section>
@endsection
