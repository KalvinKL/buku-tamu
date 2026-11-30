@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('section', 'Dashboard')

@section('content')
<div class="page-heading">
    <div><h1>Dashboard</h1><p>Ringkasan kunjungan buku tamu.</p></div>
    <a class="button button-primary" href="{{ route('admin.visits.create') }}">+ Tambah kunjungan</a>
</div>

<section class="stats-grid" aria-label="Statistik pengunjung">
    <article class="stat-card"><span>Total pengunjung</span><strong>{{ number_format($total) }}</strong><small>Semua kunjungan tercatat</small></article>
    <article class="stat-card"><span>Hari ini</span><strong>{{ number_format($today) }}</strong><small>Kunjungan hari ini</small></article>
    <article class="stat-card"><span>Bulan ini</span><strong>{{ number_format($thisMonth) }}</strong><small>Kunjungan bulan ini</small></article>
</section>

<section class="panel chart-panel">
    <div class="panel-heading">
        <div><h2>{{ $chartTitle }}</h2><p>{{ $chartDescription }}</p></div>
        <nav class="period-switch" aria-label="Periode analitik">
            @foreach (['daily' => 'Harian', 'weekly' => 'Mingguan', 'monthly' => 'Bulanan'] as $value => $label)
                <a href="{{ route('admin.dashboard', ['period' => $value]) }}" @if ($period === $value) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
    </div>
    <div class="bar-chart" role="img" aria-label="{{ $chartTitle }}">
        @foreach ($chartItems as $item)
            <div class="bar-column">
                <span class="bar-value">{{ $item['count'] }}</span>
                <div class="bar-track"><span class="bar-fill" style="height: {{ max(6, ($item['count'] / $chartMaximum) * 100) }}%"></span></div>
                <span class="bar-label">{{ $item['label'] }}</span>
            </div>
        @endforeach
    </div>
</section>

<section class="panel">
    <div class="panel-heading"><div><h2>Kunjungan terbaru</h2><p>Data kunjungan yang baru dicatat.</p></div><a class="text-link" href="{{ route('admin.visits.index') }}">Lihat semua →</a></div>
    @include('admin.visits.table', ['visits' => $recentVisits, 'compact' => true])
</section>
@endsection
