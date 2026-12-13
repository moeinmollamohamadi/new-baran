@extends('layouts.tailwind-agent')

@section('content')

    <x-agent.breadcrumb title="معاملات آب"/>

    <livewire:agent.show-water-transactions :hid="request('hid')"/>

@endsection
