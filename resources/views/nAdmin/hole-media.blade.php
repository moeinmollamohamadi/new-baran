@extends('layouts.tailwind-admin')

@section('content')

    <x-admin.breadcrumb title="چند رسانه ای ایستگاه"/>

    <livewire:admin.forms.edit-hole-media :hole="request('hole')"/>

@endsection
