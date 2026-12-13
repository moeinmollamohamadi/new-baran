@extends('layouts.tailwind-owner')

@section('content')

    <x-owner.breadcrumb title="هواشناسی "/>

    <livewire:owner.show-weather-piece :hole="request('hole')"/>

@endsection
