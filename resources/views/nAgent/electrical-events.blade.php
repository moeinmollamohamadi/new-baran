@extends('layouts.tailwind-agent')

@section('content')

    <x-agent.breadcrumb title="گزارشات برق"/>


    <livewire:agent.show-electrical-events :hid="request('hid')"/>

@endsection
