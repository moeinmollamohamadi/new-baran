@props(['id'])
<div
        id="{{ $id }}"
        @click.self="hideModal('{{$id}}')"
        class="hidden z-40 h-screen w-full fixed left-0 top-0 flex justify-center items-center bg-black bg-opacity-50">
    <div
            class="{{ $attributes['class'] }} bg-white p-4 rounded shadow-lg"
            style="{{ $attributes['style'] }} overflow-y: auto; max-height: 75vh;"
    >
        {{
            $slot
        }}
    </div>
</div>
