@extends('layouts.tailwind-owner')

@section('content')

    <x-owner.breadcrumb title="گزارش عملکرد برق"/>

    <livewire:owner.show-electrical-events/>

@endsection
