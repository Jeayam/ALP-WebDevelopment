@extends('layouts.focus')

@section('title', 'Penjelasan Visual (Mobile)')
@section('body-class', 'bg-light-surface-variant text-light-on-surface')

@section('content')
    <x-visual-modal
        :open="true"
        :inline="false"
        :close-href="route('reader')"
        :confirm-href="route('reader')"
    />
@endsection
