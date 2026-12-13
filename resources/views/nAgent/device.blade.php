@extends('layouts.tailwind-agent')

@section('content')

    <x-agent.breadcrumb title="جزئیات دستگاه"/>

    <livewire:agent.show-device :device="request('device')"/>

@endsection
