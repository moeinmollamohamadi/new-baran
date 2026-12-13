<div>

    <x-select-piece-owner></x-select-piece-owner>

    @if(count($advices) > 0 || count($forecastsTechnical) > 0 || count($forecastsPublic) > 0)
        <div class="mt-4">
            <x-tailwind-list.list>

                @foreach( $forecastsTechnical as $key=>$forecastT)

                    <x-tailwind-list.item>

                        <x-slot name="status">
                            <x-tailwind-status.status color="green">

                                بروزرسانی:
                                <p class="font-bold" style="direction: ltr;display: inline-block">
                                    {{verta($forecastT->updated_at)->format('Y/m/d')}}
                                </p>
                            </x-tailwind-status.status>
                        </x-slot>

                        <x-slot name="title">{{ $forecastT->type }}</x-slot>


                        <x-slot name="badges">
                            <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                تاریخ ثبت:
                                <p style="direction: ltr;display: inline-block">
                                    {{verta($forecastT->created_at)}}
                                </p>
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                کارشناس
                                {{ $forecastT->agricul->Name.' '.$forecastT->agricul->Lname}}
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                چاه
                                {{ $forecastT->getHoleName()}}
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="green">
                                پیشبینی تخصصی
                            </x-tailwind-badge.badge>

                        </x-slot>

                        <x-slot name="buttons">

                                <?php
                                $ownerAccepted = $forecastT->ownerAccepted();
                                ?>

                            @if($ownerAccepted)
                                <x-tailwind-btn.btn
                                        color="white"
                                        class="p-1 mr-auto border-white text-gray-500">
                                    @if($ownerAccepted->like)

                                        {{$forecastT->LikeNumber()}}
                                        <x-icons.new-like-done
                                                wire:click="$emit( 'Delete_like_forecast_technical', {{$forecastT->id}}  )"
                                                class="w-5 h-5 text-red-600 mx-1">
                                        </x-icons.new-like-done>

                                        {{$forecastT->DislikeNumber()}}
                                        <x-icons.new-dislike
                                                wire:click="$emit( 'Dis_like_forecast_technical', {{$forecastT->id}}  )"
                                                class="w-5 h-5 text-red-600 mx-1">
                                        </x-icons.new-dislike>

                                    @else
                                        {{$forecastT->LikeNumber()}}
                                        <x-icons.new-like
                                                wire:click="$emit( 'like_forecast_technical', {{$forecastT->id}}  )"
                                                class="w-5 h-5 text-red-600 mx-1">
                                        </x-icons.new-like>

                                        {{$forecastT->DislikeNumber()}}
                                        <x-icons.new-dislike-done
                                                wire:click="$emit( 'Delete_like_forecast_technical', {{$forecastT->id}}  )"
                                                class="w-5 h-5 text-red-600 mx-1">
                                        </x-icons.new-dislike-done>

                                    @endif

                                </x-tailwind-btn.btn>
                            @else
                                <x-tailwind-btn.btn
                                        color="white"
                                        class="p-1 mr-auto border-white text-gray-500">

                                    {{$forecastT->LikeNumber()}}
                                    <x-icons.new-like
                                            wire:click="$emit( 'like_forecast_technical', {{$forecastT->id}}  )"
                                            class="w-5 h-5 text-red-600 mx-1">
                                    </x-icons.new-like>

                                    {{$forecastT->DislikeNumber()}}
                                    <x-icons.new-dislike
                                            wire:click="$emit( 'Dis_like_forecast_technical', {{$forecastT->id}}  )"
                                            class="w-5 h-5 text-red-600 mx-1">
                                    </x-icons.new-dislike>

                                </x-tailwind-btn.btn>
                            @endif
                        </x-slot>


                    </x-tailwind-list.item>
                @endforeach
                @foreach( $forecastsPublic as $key=>$forecastP)

                    <x-tailwind-list.item>

                        <x-slot name="status">
                            <x-tailwind-status.status color="green">
                                بروزرسانی:
                                <p class="font-bold" style="direction: ltr;display: inline-block">
                                    {{verta($forecastP->updated_at)->format('Y/m/d')}}
                                </p>
                            </x-tailwind-status.status>
                        </x-slot>

                        <x-slot name="title">{{ $forecastP->text }}</x-slot>


                        <x-slot name="badges">
                            <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                تاریخ ثبت:
                                <p style="direction: ltr;display: inline-block">
                                    {{verta($forecastP->created_at)}}
                                </p>
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                کارشناس
                                {{ $forecastP->agricul->Name.' '.$forecastP->agricul->Lname}}
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                چاه
                                {{ $forecastP->getHoleName()}}
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="blue">
                                پیشبینی عمومی
                            </x-tailwind-badge.badge>

                        </x-slot>

                        <x-slot name="buttons">

                                <?php
                                $ownerAccepted = $forecastP->ownerAccepted();
                                ?>

                            @if($ownerAccepted)
                                <x-tailwind-btn.btn
                                        color="white"
                                        class="p-1 mr-auto border-white text-gray-500">
                                    @if($ownerAccepted->like)

                                        {{$forecastP->LikeNumber()}}
                                        <x-icons.new-like-done
                                                wire:click="$emit( 'Delete_like_forecast_public', {{$forecastP->id}}  )"
                                                class="w-5 h-5 text-red-600 mx-1">
                                        </x-icons.new-like-done>

                                        {{$forecastP->DislikeNumber()}}
                                        <x-icons.new-dislike
                                                wire:click="$emit( 'Dis_like_forecast_public', {{$forecastP->id}}  )"
                                                class="w-5 h-5 text-red-600 mx-1">
                                        </x-icons.new-dislike>

                                    @else
                                        {{$forecastP->LikeNumber()}}
                                        <x-icons.new-like
                                                wire:click="$emit( 'like_forecast_public', {{$forecastP->id}}  )"
                                                class="w-5 h-5 text-red-600 mx-1">
                                        </x-icons.new-like>

                                        {{$forecastP->DislikeNumber()}}
                                        <x-icons.new-dislike-done
                                                wire:click="$emit( 'Delete_like_forecast_public', {{$forecastP->id}}  )"
                                                class="w-5 h-5 text-red-600 mx-1">
                                        </x-icons.new-dislike-done>

                                    @endif

                                </x-tailwind-btn.btn>
                            @else
                                <x-tailwind-btn.btn
                                        color="white"
                                        class="p-1 mr-auto border-white text-gray-500">

                                    {{$forecastP->LikeNumber()}}
                                    <x-icons.new-like
                                            wire:click="$emit( 'like_forecast_public', {{$forecastP->id}}  )"
                                            class="w-5 h-5 text-red-600 mx-1">
                                    </x-icons.new-like>

                                    {{$forecastP->DislikeNumber()}}
                                    <x-icons.new-dislike
                                            wire:click="$emit( 'Dis_like_forecast_public', {{$forecastP->id}}  )"
                                            class="w-5 h-5 text-red-600 mx-1">
                                    </x-icons.new-dislike>

                                </x-tailwind-btn.btn>
                            @endif
                        </x-slot>


                    </x-tailwind-list.item>
                @endforeach
                @foreach( $advices as $key=>$advice)
                    <x-tailwind-list.item>

                        <x-slot name="status">
                            <x-tailwind-status.status color="green">
                                بروزرسانی:
                                <p class="font-bold" style="direction: ltr;display: inline-block">
                                    {{verta($advice->updated_at)->format('Y/m/d')}}
                                </p>
                            </x-tailwind-status.status>
                        </x-slot>

                        <x-slot name="title">{{ $advice->GetTitle() }}</x-slot>

                        <p>
                            {{ $advice->text }}
                        </p>

                        <x-slot name="badges">
                            <x-tailwind-badge.badge class="m-1 p-1" color="yellow">
                                تاریخ ثبت:
                                <p style="direction: ltr;display: inline-block">
                                    {{verta($advice->created_at)->format('Y/m/d H:i')}}
                                </p>
                            </x-tailwind-badge.badge>
                            <x-tailwind-badge.badge class="m-1 p-1" color="pink">
                                {{ $advice->getAuthorName()}}
                            </x-tailwind-badge.badge>
                            @if(isset($advice->hole_id))
                                <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                    چاه
                                    {{ $advice->getNameHole($advice->hole_id)}}
                                </x-tailwind-badge.badge>
                            @else
                                <x-tailwind-badge.badge class="m-1 p-1" color="purple">
                                    {{ $advice->getCity()}}
                                </x-tailwind-badge.badge>
                            @endif
                            <x-tailwind-badge.badge class="m-1 p-1" color="indigo">
                                توصیه
                            </x-tailwind-badge.badge>


                        </x-slot>

                        <x-slot name="buttons">

                                <?php
                                $ownerAccepted = $advice->ownerAccepted();
                                ?>

                            @if($ownerAccepted)
                                <x-tailwind-btn.btn
                                        color="white"
                                        class="p-1 mr-auto border-white text-gray-500">
                                    @if($ownerAccepted->like)

                                        {{$advice->LikeNumber()}}
                                        <x-icons.new-like-done
                                                wire:click="$emit( 'Delete_like_advice', {{$advice->id}}  )"
                                                class="w-5 h-5 text-red-600 mx-1">
                                        </x-icons.new-like-done>

                                        {{$advice->DislikeNumber()}}
                                        <x-icons.new-dislike
                                                wire:click="$emit( 'Dis_like_advice', {{$advice->id}}  )"
                                                class="w-5 h-5 text-red-600 mx-1">
                                        </x-icons.new-dislike>

                                    @else
                                        {{$advice->LikeNumber()}}
                                        <x-icons.new-like
                                                wire:click="$emit( 'like_advice', {{$advice->id}}  )"
                                                class="w-5 h-5 text-red-600 mx-1">
                                        </x-icons.new-like>

                                        {{$advice->DislikeNumber()}}
                                        <x-icons.new-dislike-done
                                                wire:click="$emit( 'Delete_like_advice', {{$advice->id}}  )"
                                                class="w-5 h-5 text-red-600 mx-1">
                                        </x-icons.new-dislike-done>

                                    @endif

                                </x-tailwind-btn.btn>
                            @else
                                <x-tailwind-btn.btn
                                        color="white"
                                        class="p-1 mr-auto border-white text-gray-500">

                                    {{$advice->LikeNumber()}}
                                    <x-icons.new-like
                                            wire:click="$emit( 'like_advice', {{$advice->id}}  )"
                                            class="w-5 h-5 text-red-600 mx-1">
                                    </x-icons.new-like>

                                    {{$advice->DislikeNumber()}}
                                    <x-icons.new-dislike
                                            wire:click="$emit( 'Dis_like_advice', {{$advice->id}}  )"
                                            class="w-5 h-5 text-red-600 mx-1">
                                    </x-icons.new-dislike>

                                </x-tailwind-btn.btn>
                            @endif
                        </x-slot>


                    </x-tailwind-list.item>
                @endforeach

            </x-tailwind-list.list>
        </div>

    @else
        <h1 CLASS="py-5 text-red-900 text-center text-xl">برای این چاه هیچ توصیه ای ثبت نشده است</h1>

    @endif
</div>
