<div class="container sm:mx-auto md:my-16 sm:my-8">
    <div class="sm:flex justify-center flex-column items-center">

        <div class="w-auto  xl:w-1/3  sm:w-3/5 md:w-3/5 lg:w-2/5  md:mx-auto">

            <img src="{{ url('img/logo.png') }}" class="mx-auto mb-6 mt-4 " style="height: 10vh" alt="logo">

            <div class="w-auto mx-4 shadow bg-white px-2 py-6 rounded-lg text-center items-center">

                <h3 class="text-2xl text-center"><b>ورود</b></h3>

                <form
                        wire:submit.prevent="verify"
                        class="px-6 py-4 mb-4 bg-white rounded"
                >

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
                        <label class="block mb-2 text-sm font-bold text-gray-700" for="username">
                            موبایل
                        </label>
                        <input
                                class="w-full text-center px-3 py-2 text-sm leading-tight text-gray-700 border rounded shadow appearance-none focus:outline-none focus:shadow-outline"
                                id="username"
                                type="text"
                                inputmode="numeric"
                                value="{{ $mobile }}"
                                disabled
                        />
                        <a class="mt-2 inline-block cursor-pointer text-blue-500" href="{{ route('login') }}">تصحیح یا
                            تغییر موبایل؟</a>
                    </div>
                    <div class="mb-5">
                        <label class="block mb-2 text-sm font-bold text-gray-700" for="password">
                            رمز عبور
                        </label>
                        <p class="text-sm text-yellow-600 mb-2">
                            رمز عبور ثابت را وارد کنید یا درخواست رمز عبور موقت کنید.
                        </p>
                        <input
                                class="w-full text-center px-3 py-2 text-sm leading-tight text-gray-700 border @if(session('invalidPass')) mb-3 border-red-500 @endif rounded shadow appearance-none focus:outline-none focus:shadow-outline"
                                id="password"
                                name="password"
                                type="password"
                                wire:model.lazy="password"
                                placeholder="******"
                                minlength="{{ \Kavoshgaran\Auth\Authenticate::MIN_PASS_LEN }}"
                                maxlength="{{ \Kavoshgaran\Auth\Authenticate::MAX_PASS_LEN }}"
                                autofocus
                        />
                        @error('password')
                        <p class="text-xs italic text-red-500">{{ $message }}</p>
                        @endif
                    </div>
                    <div class="mb-2 mt-8 text-center">
                        <button
                                class="w-full px-4 py-2 font-bold text-white bg-blue-500 rounded-full hover:bg-blue-700 focus:outline-none focus:shadow-outline"
                                type="submit"
                        >
                            ورود
                        </button>
                    </div>

                    <div class="text-center">
                        <button
                                class="w-full px-4 py-2 font-bold text-white bg-purple-500 rounded-full hover:bg-purple-700 focus:outline-none focus:shadow-outline"
                                wire:click="sendPass"
                                type="button"
                        >
                            دریافت رمز عبور موقت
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

