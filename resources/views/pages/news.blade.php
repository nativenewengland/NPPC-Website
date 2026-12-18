@extends('app')

@section('title', ($newsSection ?? 'News').' | NPPC')
@section('meta_description', 'Browse '.strtolower($newsSection ?? 'news').' from the National Political Prisoner Coalition on political imprisonment in the United States.')
@section('head')
    <meta name="description" content="@yield('meta_description')">
@endsection

@section('body')
    <livewire:articles-grid :section="$newsSection ?? null" />
@endsection
