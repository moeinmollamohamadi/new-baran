@extends('layouts.tailwind-admin')

@section('content')

    <x-admin.breadcrumb title="جزئیات کشاورز"/>

    <livewire:admin.show-owner :owner="request('owner')"/>

@endsection
