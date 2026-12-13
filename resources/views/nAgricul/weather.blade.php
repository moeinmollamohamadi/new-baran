@extends('layouts.tailwind-agricul')

@section('content')

    <livewire:agricul.show-weather :hole="request('hole')"/>

@endsection

