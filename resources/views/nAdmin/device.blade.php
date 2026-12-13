@extends('layouts.tailwind-admin')

@section('content')

    @php($device = \App\Models\Device::query()->find(request('device')))

    {{--    <x-admin.breadcrumb :title="'جزئیات دستگاه ' . $device->Place  . ' ایستگاه ' . $device->hole->Name"/>--}}

    <livewire:admin.show-device :device="request('device')"/>

@endsection
