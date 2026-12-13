@extends('layouts.tailwind-agent')

@section('content')

    <x-admin.breadcrumb title="جزئیات قطعه"/>

    <livewire:agent.show-piece :piece="request('piece')"/>

@endsection
