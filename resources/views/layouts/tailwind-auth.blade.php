@extends('layouts.tailwind-base')

@section('body')

    @yield('content')

    @isset($slot)
        {{ $slot }}
    @endisset

@endsection
