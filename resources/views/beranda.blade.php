@extends('layouts.panel')
@section('judul', $judul)
@section('isi')
    <h1 class="text-2xl font-bold text-navy">{{ $judul }}</h1>
    <p class="text-sm text-slate-500">Pilih menu di samping untuk mulai.</p>
@endsection