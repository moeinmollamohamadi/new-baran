@extends('layouts.tailwind-owner')

@section('content')

    <x-owner.breadcrumb title="معاملات آب"/>

    <livewire:owner.show-water-transactions :hid="request('hid')"/>

@endsection
