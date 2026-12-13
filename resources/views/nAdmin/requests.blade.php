@extends('layouts.tailwind-admin')

@section('content')

    <x-admin.breadcrumb title="مدیریت درخواست ها"/>

    <livewire:admin.show-requests/>

@endsection

