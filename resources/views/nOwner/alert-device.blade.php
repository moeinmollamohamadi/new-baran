@extends('layouts.tailwind-owner')

@section('content')

    <x-owner.breadcrumb title="هشدارهای دستگاه"/>

    <livewire:owner.show-alert-device/>

@endsection

