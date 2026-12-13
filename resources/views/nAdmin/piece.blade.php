@extends('layouts.tailwind-admin')

@section('content')

    <x-admin.breadcrumb title="جزئیات قطعه"/>

    <livewire:admin.show-piece :piece="request('piece')"/>

@endsection
