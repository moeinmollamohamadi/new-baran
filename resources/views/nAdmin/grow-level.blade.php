@extends('layouts.tailwind-admin')

@section('content')

    <x-admin.breadcrumb title="جزئیات مرحله رشد"/>

    <livewire:admin.show-grow-level :product="request('product')" :level="request('level')"/>

@endsection
