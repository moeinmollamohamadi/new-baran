@extends('layouts.tailwind-admin')

@section('content')

    <x-admin.breadcrumb title="هشدار ها"/>

    <livewire:admin.show-alerts/>

@endsection
