@extends('layouts.tailwind-admin')

@section('content')

    <x-admin.breadcrumb title="جزئیات آفت"/>

    <livewire:admin.show-pest :pest="request('pest')"/>

@endsection
