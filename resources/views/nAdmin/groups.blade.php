@extends('layouts.tailwind-admin')

@section('content')

    <x-admin.breadcrumb title="گروه ها"/>

    <x-global.floating-button
            @click="showModal('insert-modal')"
            class="bg-green-600 rounded-full hover:bg-green-800"
    >
        <span class="iconify w-8 h-8 inline-block" data-icon="ant-design:plus-outlined" data-inline="false"></span>
    </x-global.floating-button>

    <x-global.modal id="insert-modal" class="w-auto sm:w-1/2 lg:w-1/3 m-4">
        <livewire:admin.components.forms.add-group/>
    </x-global.modal>

    <livewire:admin.group-list/>
@endsection
