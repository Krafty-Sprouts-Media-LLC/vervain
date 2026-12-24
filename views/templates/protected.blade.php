{{-- An item behind a password: its title, core's line saying so, and core's form. --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    <div class="in">
        <div class="story alone">
            <header class="top">
                <h1 id="page-h" tabindex="-1">{{ $page->title }}</h1>
                <p class="top-say">{{ $page->lead() }}</p>
            </header>
            <x-teme::password-form :page="$page" />
        </div>
    </div>
@endsection
