@extends('layouts.tailwind-admin')

@section('content')

    <x-admin.breadcrumb title="جزئیات ایستگاه"/>

    <livewire:admin.show-hole :hole="request('hole')"/>

@endsection
