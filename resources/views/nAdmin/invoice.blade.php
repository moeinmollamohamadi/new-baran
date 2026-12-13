@extends('layouts.tailwind-admin')

@section('content')

    <x-admin.breadcrumb title="مدیریت فاکتور"/>

    <livewire:admin.show-invoice :invoice="request('invoice')"/>

@endsection

