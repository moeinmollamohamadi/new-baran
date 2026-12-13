@extends('layouts.tailwind-agent')

@section('content')

    <x-agent.breadcrumb title="نوبت آبیاری کشاورزان"/>

    <livewire:agent.show-farmers-water-turn :hid="request('hid')"/>

@endsection
