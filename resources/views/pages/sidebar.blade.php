@extends('layouts.overlay')

@section('title', 'Sidebar Menu (Mobile)')

@section('backdrop')
    <x-home-backdrop opacity-class="opacity-30" hero-height-class="h-48" />
@endsection

@section('content')
    <x-sidebar-drawer
        :open="true"
        :inline="false"
        :close-href="route('home')"
        :child-name="$profile['full_name']"
        :grade="$profile['grade']"
        :stars="(string) $profile['stars']"
    />
@endsection
