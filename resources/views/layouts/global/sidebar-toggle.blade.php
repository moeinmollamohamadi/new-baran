<div class="fixed bottom-0 bg-gray-300 w-full box-shadow " style="z-index: 9999;">
    <div class="w-full flex justify-center items-center">
        <button @click="isSidebarOpen = !isSidebarOpen"
                class="p-2 rounded-md mx-auto  lg:inline">
            <svg
                    class="w-4 h-4 font-bold text-gray-900"
                    :class="{'transform transition-transform -rotate-180': !isSidebarOpen}"
                    xmlns="http://www.w3.org/2000/svg"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
            </svg>
        </button>
    </div>
</div>
