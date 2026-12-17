@extends('layouts.overlay')

@section('title', 'Pratinjau Buku (Mobile)')

@section('backdrop')
    <x-home-backdrop opacity-class="opacity-35" hero-height-class="h-44" :highlight-first-card="true" />
@endsection

@section('content')
    <x-book-preview-modal :open="true" :inline="false" :close-href="route('home')" />
@endsection
