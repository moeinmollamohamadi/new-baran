<div>
    <div class="px-3 md:px-8 h-auto">
        <div class="w-full">
            <div class="w-full bg-white rounded-xl shadow-md p-4 ">
                <x-tailwind-list.bar class="mt-4">
                    <x-tailwind-list.bar-link-btn href="{{ route('nAdmin.add-question') }}">
                        <x-slot name="icon">
                            <x-icons.plus class="w-5 h-5"/>
                        </x-slot>
                        <x-slot name="title">افزودن سوال</x-slot>
                    </x-tailwind-list.bar-link-btn>
                </x-tailwind-list.bar>
                <div class="p-4">
                    <div class="overflow-x-auto">

                        @foreach($questions as $question)
                            <x-tailwind-modal.confirm-delete name="سوال {{$question->question}}"
                                                             id="{{ $question->id }}"/>


                            <div x-data="{ reportsOpen: false }">
                                <div class='w-full'>
                                    <div @click="reportsOpen = !reportsOpen"
                                         class='flex items-center text-gray-600 w-full border-b overflow-hidden mt-32 md:mt-0 mb-5 mx-auto'>
                                        <div class='w-10 border-r px-2 transform transition duration-300 ease-in-out'
                                             :class="{'rotate-90': reportsOpen,' -translate-y-0.0': !reportsOpen }">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                 stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                      d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                                            </svg>
                                        </div>
                                        <div class='flex items-center px-2 py-3'>
                                            <div class='mx-3'>
                                                <button class="hover:underline">
                                                    {{$question->question}}
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class=" p-5 md:p-0 w-full transform transition duration-300 ease-in-out border-b pb-10"
                                         x-show="reportsOpen">
                                        {{$question->answer}}

                                        <div class="my-1  p-1">
                                            <p class="text-gray-400 text-left">
                                                {{verta($question->updated_at)->format('Y/m/d')}}
                                            </p>
                                        </div>
                                        <div class="my-1  p-1">
                                            <button onclick="showModal('delete-modal-{{ $question->id }}')"
                                                    class="text-red-500 px-2 py-1 rounded bg-red-200">
                                                حذف
                                            </button>
                                            <a href="{{url(route('nAdmin.edit-question',['question_id'=>$question->id]))}}"
                                               class="text-yellow-500 px-2 py-1 rounded bg-yellow-200 ">
                                                ویرایش
                                            </a>

                                        </div>
                                    </div>

                                </div>
                            </div>

                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
