@extends('layouts.admin')

@section('title', $heading)
@section('section', $heading)

@section('content')
<div class="page-heading">
    <div><h1>{{ $heading }}</h1><p>Waktu kunjungan akan dicatat otomatis oleh sistem.</p></div>
    <a class="button button-outline" href="{{ route('admin.visits.index') }}">← Kembali</a>
</div>

<section class="panel form-panel">
    @if ($errors->any())<div class="notice notice-error" role="alert">Periksa kembali data yang ditandai.</div>@endif
    <form method="post" action="{{ $visit->exists ? route('admin.visits.update', $visit) : route('admin.visits.store') }}" class="stack-form">
        @csrf
        @if ($visit->exists) @method('PUT') @endif
        <div class="field"><label for="name">Nama lengkap <span class="required">*</span></label><input id="name" name="name" value="{{ old('name', $visit->name) }}" maxlength="120" required>@error('name')<small class="field-error">{{ $message }}</small>@enderror</div>
        <div class="field"><label for="organization">Instansi / asal pengunjung <span class="required">*</span></label><input id="organization" name="organization" value="{{ old('organization', $visit->organization) }}" maxlength="160" required>@error('organization')<small class="field-error">{{ $message }}</small>@enderror</div>
        <div class="field"><label for="purpose">Keperluan kunjungan <span class="required">*</span></label><input id="purpose" name="purpose" value="{{ old('purpose', $visit->purpose) }}" maxlength="180" required>@error('purpose')<small class="field-error">{{ $message }}</small>@enderror</div>
        <div class="field"><label for="message">Pesan atau kesan</label><textarea id="message" name="message" rows="4" maxlength="1000">{{ old('message', $visit->message) }}</textarea>@error('message')<small class="field-error">{{ $message }}</small>@enderror</div>
        <div class="form-actions"><button class="button button-primary" type="submit">Simpan data</button><a class="button button-outline" href="{{ route('admin.visits.index') }}">Batal</a></div>
    </form>
</section>
@endsection
