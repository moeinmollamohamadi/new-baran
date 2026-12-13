<div class="flex items-center space-x-3">
    <!-- Toggle sidebar button -->
    <button @click="isSidebarOpen = !isSidebarOpen"
            class="p-2 bg-white border ml-3 rounded-md focus:outline-none focus:ring lg:hidden">

        <svg class="w-4 h-4 text-gray-600"
             :class="{'transform transition-transform -rotate-180': !isSidebarOpen}"
             xmlns="http://www.w3.org/2000/svg" aria-hidden="true"
             focusable="false" width="1em" height="1em"
             style="-ms-transform: rotate(360deg); -webkit-transform: rotate(360deg); transform: rotate(360deg);"
             preserveAspectRatio="xMidYMid meet" viewBox="0 0 512 512">
            <path fill="currentColor" d="M80 96h352v32H80z"/>
            <path fill="currentColor" d="M80 240h352v32H80z"/>
            <path fill="currentColor" d="M80 384h352v32H80z"/>
        </svg>
    </button>
    <span class="p-2 text-xl font-semibold tracking-wider uppercase">
        <x-logo class="h-12"/>
    </span>
</div>
