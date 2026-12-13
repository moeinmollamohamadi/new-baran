@extends('layouts.tailwind-owner')

@section('content')

    <x-breadcrumb.bar>
        <x-breadcrumb.parent href="{{ route('nOwner.dashboard') }}">
            <x-icons.home class="inline w-5 h-5"/>
            پنل کشاورز
        </x-breadcrumb.parent>
        <x-breadcrumb.child href="#">
            تقویم آبیاری
        </x-breadcrumb.child>
    </x-breadcrumb.bar>

    <livewire:owner.show-calendar-water/>

@endsection
