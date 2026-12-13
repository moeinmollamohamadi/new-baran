<div class="grid gap-4">
    <h3 class="text-1xl font-bold">ایجاد گروه</h3>

    <div class="md:col-start-1">
        <label class="block text-gray-700 font-bold mb-2">
            نام گروه
        </label>
        <input
                wire:model.debounce.500ms="newGroupName"
                name="newGroupName"
                class="form-input block w-full sm:text-sm sm:leading-5"
                placeholder="نام گروه"
        >

        @error('newGroupName')
        <p class="pt-2 text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-start-1">
        <label class="block text-gray-700 font-bold mb-2">
            توضیحات
        </label>
        <textarea wire:model.debounce.500ms="newGroupDesc"
                  name="newGroupDesc"
                  class="form-input block w-full sm:text-sm sm:leading-5"
                  placeholder="توضیحات"
                  cols="30"
                  rows="10"></textarea>

        @error('newGroupDesc')
        <p class="pt-2 text-red-500">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <button class="inline text-blue-500 hover:bg-blue-200 text-center rounded p-2"
                @click="hideModal('insert-modal')">انصراف
        </button>
        <button class="inline text-yellow-500 hover:bg-yellow-200 text-center rounded p-2"
                @click="hideModal('insert-modal')"
                wire:click="insert"> افزودن
        </button>
    </div>
</div>
