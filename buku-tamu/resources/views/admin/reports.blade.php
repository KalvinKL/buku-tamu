@extends('layouts.admin')

@section('title', 'Laporan Kunjungan')
@section('section', 'Laporan')

@section('content')
<div class="page-heading">
    <div><h1>Laporan kunjungan</h1><p>Filter dan unduh data berdasarkan rentang tanggal.</p></div>
</div>
<section class="panel">
    <form method="get" action="{{ route('admin.reports') }}" class="filter-form report-filter">
        <div class="field"><label for="from">Dari tanggal</label><input id="from" name="from" type="date" value="{{ $filters['from'] ?? '' }}"></div>
        <div class="field"><label for="to">Sampai tanggal</label><input id="to" name="to" type="date" value="{{ $filters['to'] ?? '' }}">@error('to')<small class="field-error">{{ $message }}</small>@enderror</div>
        <button class="button button-primary filter-button" type="submit">Tampilkan</button>
        <a class="button button-outline filter-button" href="{{ route('admin.reports') }}">Reset</a>
        <a class="button button-outline filter-button" href="{{ route('admin.reports.export', request()->only('from', 'to')) }}">Unduh CSV</a>
    </form>
    <div class="report-total"><strong>{{ number_format($total) }}</strong><span>kunjungan pada periode terpilih</span></div>
    @include('admin.visits.table', ['visits' => $visits])
    <div class="pagination-wrap">{{ $visits->links() }}</div>
</section>
@endsection
