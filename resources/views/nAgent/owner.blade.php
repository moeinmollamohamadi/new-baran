@extends('layouts.tailwind-agent')

@section('content')

    <x-agent.breadcrumb title="جزئیات کشاورز"/>

    <livewire:agent.show-owner :owner="request('owner')"/>

@endsection
