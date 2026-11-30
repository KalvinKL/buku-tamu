@extends('layouts.admin')

@section('title', 'Data Pengunjung')
@section('section', 'Data pengunjung')

@section('content')
<div class="page-heading">
    <div><h1>Data pengunjung</h1><p>Cari dan kelola semua kunjungan.</p></div>
    <a class="button button-primary" href="{{ route('admin.visits.create') }}">+ Tambah kunjungan</a>
</div>

<section class="panel">
    <form method="get" action="{{ route('admin.visits.index') }}" class="filter-form">
        <div class="field filter-search"><label for="name">Cari nama</label><input id="name" name="name" value="{{ request('name') }}" placeholder="Nama pengunjung"></div>
        <div class="field"><label for="organization">Instansi</label><select id="organization" name="organization"><option value="">Semua instansi</option>@foreach ($organizations as $organization)<option value="{{ $organization }}" @selected(request('organization') === $organization)>{{ $organization }}</option>@endforeach</select></div>
        <div class="field"><label for="date">Tanggal</label><input id="date" name="date" type="date" value="{{ request('date') }}"></div>
        <button class="button button-primary filter-button" type="submit">Terapkan</button>
        <a class="button button-outline filter-button" href="{{ route('admin.visits.index') }}">Reset</a>
    </form>
    @include('admin.visits.table', ['visits' => $visits])
    <div class="pagination-wrap">{{ $visits->links() }}</div>
</section>
@endsection
