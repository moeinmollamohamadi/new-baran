@extends('layouts.tailwind-agent')

@section('content')

    <x-agent.breadcrumb title="مشاهده وضعیت جوی"/>

    <livewire:agent.show-weather :hole="request('hole')"/>

@endsection

