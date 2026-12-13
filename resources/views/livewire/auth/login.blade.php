<div class="container sm:mx-auto md:my-16 sm:my-8">
    <div class="sm:flex justify-center flex-column items-center">

        <div class="w-auto  xl:w-1/3  sm:w-3/5 md:w-3/5 lg:w-2/5  md:mx-auto">

            <img src="{{ url('img/logo.png') }}" class="mx-auto mb-6 mt-4 " style="height: 10vh" alt="logo">

            <div class="w-auto mx-4 shadow bg-white px-2 py-6 rounded-lg text-center items-center">

                <h3 class="text-2xl text-center"><b>ورود</b></h3>

                <form
                        class="px-6 py-4 mb-4 bg-white rounded"
                        action="{{ route('verify') }}"
                        method="post">

                    @if(session()->has('custom_alert'))
                        @foreach(session('custom_alert') as $alert)
                            <div class="mt-4 pb-2">
                                <x-global.alert :color="$alert['color']"
                                                :title="$alert['title']"
                                                :text="$alert['text']"/>
                            </div>
                        @endforeach
                    @endif

                    <div class="mb-4">

                        @csrf

                        <label class="block mb-2 text-sm font-bold text-gray-700" for="username">
                            موبایل
                        </label>
                        <input
                                class="w-full text-center px-3 py-2 text-sm leading-tight text-gray-700 border rounded shadow appearance-none focus:outline-none focus:shadow-outline"
                                id="username"
                                name="mobile"
                                type="text"
                                inputmode="numeric"
                                placeholder="09123456789"
                                value="{{ old('mobile') }}"
                                wire:model.lazy="mobile"
                                required
                                minlength="10"
                                max="11"
                                autofocus
                        />
                        @error('mobile')
                        <p class="text-xs italic text-red-500">{{ $message }}</p>
                        @endif
                    </div>
                    <div class="mt-8 text-center">
                        <button
                                class="w-full px-4 py-2 font-bold text-white bg-blue-500 rounded-full hover:bg-blue-700 focus:outline-none focus:shadow-outline"
                                type="submit"
                        >
                            مرحله بعد
                        </button>
                    </div>
                </form>
            </div>

            <div class="text-center text-sm text-gray-700 mt-4">
                کاوشگران آب و پایشگران هوا رفسنجان
                &copy; {{ verta()->year }}
            </div>

        </div>
    </div>
</div>
