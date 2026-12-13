@extends('layouts.tailwind-agricul')

@section('content')

    <x-agricul.breadcrumb title="مدیریت فاکتور"/>

    <livewire:agricul.show-invoice :invoice="request('invoice')"/>

@endsection

