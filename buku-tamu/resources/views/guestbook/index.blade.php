@extends('layouts.public')

@section('title', 'Buku Tamu Sekolah')

@section('content')
<div class="public-shell">
    @if (session('success'))
        <div class="notice notice-success" role="status">{{ session('success') }}</div>
    @endif

    <section class="guestbook-hero" id="formulir">
        <div class="welcome-copy">
            <span class="eyebrow"><span class="status-dot"></span> BUKU TAMU DIGITAL</span>
            <h1>Selamat datang,<br>tamu sekolah.</h1>
            <p class="welcome-lead">Silakan isi buku tamu sebelum memulai kunjungan.<br class="desktop-break"> Catatan Anda membantu kami menyambut lebih baik.</p>

            <div class="welcome-note">
                <span class="note-icon" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none">
                        <path d="M5 7.5c4.2-1.6 7.4-1.1 11 1v17c-3.6-2.1-6.8-2.5-11-1V7.5Zm22 0c-4.2-1.6-7.4-1.1-11 1v17c3.6-2.1 6.8-2.5 11-1V7.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="M16 9v16" stroke="currentColor" stroke-width="1.5"/>
                    </svg>
                </span>
                <span><strong>Pengisian singkat, sambutan hangat.</strong><small>Waktu kunjungan dicatat otomatis oleh sistem.</small></span>
            </div>
            <p class="privacy-note"><span class="check-mark">✓</span> Data digunakan untuk pencatatan kunjungan sekolah.</p>
        </div>

        <section class="form-card" aria-labelledby="form-title">
            <div class="form-heading">
                <div>
                    <h2 id="form-title">Formulir kunjungan</h2>
                    <p>Mohon lengkapi informasi berikut.</p>
                </div>
                <span class="form-tag"><span class="status-dot"></span> KUNJUNGAN</span>
            </div>

            @if ($errors->any())
                <div class="notice notice-error" role="alert">Periksa kembali data yang ditandai, lalu coba simpan lagi.</div>
            @endif

            <form method="post" action="{{ route('guestbook.store') }}" class="stack-form">
                @csrf
                <div class="field">
                    <label for="name">Nama lengkap <span class="required">*</span></label>
                    <input id="name" name="name" value="{{ old('name') }}" maxlength="120" autocomplete="name" placeholder="Masukkan nama lengkap" required aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}" aria-describedby="name-error">
                    @error('name')<small class="field-error" id="name-error">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="organization">Instansi / asal pengunjung <span class="required">*</span></label>
                    <input id="organization" name="organization" value="{{ old('organization') }}" maxlength="160" placeholder="Contoh: Orang tua siswa, Dinas Pendidikan" required aria-invalid="{{ $errors->has('organization') ? 'true' : 'false' }}" aria-describedby="organization-error">
                    @error('organization')<small class="field-error" id="organization-error">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="purpose">Keperluan kunjungan <span class="required">*</span></label>
                    <input id="purpose" name="purpose" value="{{ old('purpose') }}" maxlength="180" placeholder="Tuliskan keperluan kunjungan" required aria-invalid="{{ $errors->has('purpose') ? 'true' : 'false' }}" aria-describedby="purpose-error">
                    @error('purpose')<small class="field-error" id="purpose-error">{{ $message }}</small>@enderror
                </div>
                <div class="field">
                    <label for="message">Pesan atau kesan <span class="optional">(opsional)</span></label>
                    <textarea id="message" name="message" rows="3" maxlength="1000" placeholder="Tuliskan pesan atau kesan Anda">{{ old('message') }}</textarea>
                    @error('message')<small class="field-error">{{ $message }}</small>@enderror
                </div>
                <div class="timestamp-note"><span class="check-mark">✓</span> Tanggal dan waktu kunjungan tercatat otomatis.</div>
                <button class="button button-primary button-submit" type="submit">Simpan kunjungan <span aria-hidden="true">→</span></button>
            </form>
        </section>
    </section>

    <section class="recent-section" id="kunjungan">
        <div class="section-heading">
            <div>
                <h2>Kunjungan terbaru</h2>
                <p>Terima kasih telah berkunjung ke sekolah kami.</p>
            </div>
        </div>

        @if ($visits->isEmpty())
            <div class="empty-state">
                <span class="empty-icon" aria-hidden="true">B</span>
                <strong>Belum ada kunjungan</strong>
                <p>Daftar pengunjung akan muncul di sini setelah formulir diisi.</p>
            </div>
        @else
            <div class="visit-list">
                @foreach ($visits as $visit)
                    <article class="visit-row">
                        <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($visit->name, 0, 1)) }}</span>
                        <div class="visit-main">
                            <strong>{{ $visit->name }}</strong>
                            <span>{{ $visit->organization }} <span class="separator">·</span> {{ $visit->purpose }}</span>
                            @if ($visit->message)
                                <p>{{ $visit->message }}</p>
                            @endif
                        </div>
                        <time datetime="{{ $visit->created_at->toIso8601String() }}">{{ $visit->created_at->translatedFormat('d M Y, H:i') }}</time>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
