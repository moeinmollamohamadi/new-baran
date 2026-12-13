
   <div>
{{--       <x-select-piece-owner></x-select-piece-owner>--}}

       {{-- انتخاب چاه --}}
       <x-select-box model="hid" class="mt-4">
           <x-slot name="options">
               <option value="0">همه چاه ها</option>
               @foreach($holes as $hole)
                   <option value="{{ $hole->id }}">
                       {{$hole->id}} - چاه {{ $hole->Name }}
                   </option>
               @endforeach
           </x-slot>
       </x-select-box>

       {{-- نمایش چاه انتخاب شده --}}
       @if($hid)
           <div class="mt-4 p-2 text-center font-bold bg-blue-200 rounded text-blue-500">
               فیلتر شده بر اساس چاه :
               {{ \App\Models\Hole::query()->findOrFail($hid)['Name'] }}
           </div>
       @endif

       <div class="mt-4">
           @if($logs->count() > 0)
               <x-tailwind-list.list>
                   @foreach($logs as $log)
                       <x-tailwind-list.item>

                           <x-slot name="rslot">
                               @if($log->Alart_Type == 'ACOFF')
                                   <x-icons.off class="w-12 h-12 mt-3 hidden md:block text-red-700"/>
                               @else
                                   <x-icons.electrical class="w-12 h-12 mt-3 hidden md:block text-green-700"/>
                               @endif
                           </x-slot>

                           <x-slot name="status">
                               @if($log->isSeen)
                                   <x-tailwind-status.status color="green">
                                       مشاهده شده
                                   </x-tailwind-status.status>
                               @else
                                   <x-tailwind-status.status color="red">
                                       مشاهده نشده
                                   </x-tailwind-status.status>
                               @endif
                           </x-slot>

                           <x-slot name="title">
                               {{$log->Alart_Type == 'ACOFF' ? 'خاموش' : 'روشن'}}
                           </x-slot>

                           <x-slot name="badges">
                               <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                   چاه
                                   {{ $log->hole->Name }}
                               </x-tailwind-badge.badge>

                               <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                   {{ $log->Time }}
                                   {{ verta($log->Date)->formatJalaliDate() }}
                               </x-tailwind-badge.badge>
                           </x-slot>

                       </x-tailwind-list.item>
                   @endforeach
               </x-tailwind-list.list>

               <div class="mt-2">
                   {{ $logs->links() }}
               </div>
           @else
               <h1 class="text-center text-red-900 py-6">
                   هیچ گزارشی ثبت نشده است
               </h1>
           @endif
       </div>
   </div>

      <div class="mt-4">
         @if($logs->count() > 0)
            <x-tailwind-list.list>
               @foreach($logs as $log)
                  <x-tailwind-list.item>

                     <x-slot name="rslot">
                        @if($log->Alart_Type == 'ACOFF')
                           <x-icons.off class="w-12 h-12 mt-3 hidden md:block text-red-700	"/>
                        @else
                           <x-icons.electrical class="w-12 h-12 mt-3 hidden md:block text-green-700	"/>
                        @endif
                     </x-slot>

                     <x-slot name="status">
                        @if($log->isSeen )
                           <x-tailwind-status.status color="green">
                              مشاهده شده
                           </x-tailwind-status.status>
                        @else
                           <x-tailwind-status.status color="red">
                              مشاهده نشده
                           </x-tailwind-status.status>
                        @endif
                     </x-slot>

                     <x-slot name="title">
                        {{$log->Alart_Type == 'ACOFF' ? 'خاموش' : 'روشن'}}
                     </x-slot>

                     <x-slot name="badges">
                        <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                           چاه
                           {{   $log->hole->Name}}
                        </x-tailwind-badge.badge>
                        <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                           {{ $log->Time }}

                           {{ verta($log->Date)->formatJalaliDate() }}
                        </x-tailwind-badge.badge>
                        {{--
                                                    @if($log->Alart_Type == 'ACOFF')
                                                        <x-tailwind-badge.badge class="m-1 p-1" color="red">
                                                            {{$log->Alart_Type == 'ACOFF' ? 'خاموش' : 'روشن'}}
                                                        </x-tailwind-badge.badge>
                                                    @else
                                                        <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                                            {{$log->Alart_Type == 'ACOFF' ? 'خاموش' : 'روشن'}}
                                                        </x-tailwind-badge.badge>
                                                    @endif
                        --}}
                     </x-slot>
                     {{--
                                             <p style="direction: ltr;">
                                             </p>
                     --}}
                  </x-tailwind-list.item>
               @endforeach
            </x-tailwind-list.list>
            <div class="mt-2">{{ $logs->links() }}</div>
         @else
            <h1 class="text-center text-red-900 py-6">هیچ گزارشی ثبت نشده است</h1>
         @endif
      </div>

      {{-- Success is as dangerous as failure. --}}
   </div>


