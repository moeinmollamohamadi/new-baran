@extends('layouts.tailwind-admin')

@section('content')

    <x-admin.breadcrumb title="مدیریت فاکتور"/>

    <livewire:admin.show-not-invoice :user="request('user')"/>

@endsection

