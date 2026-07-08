<nav
    class="sticky top-0 left-0 z-50 w-full py-2 text-white border-b bg-dark bg-opacity-80 backdrop-blur-lg border-white/10 navbar">
    <div class="flex items-center justify-between max-w-[95%] m-auto w-full px-2">
        <a href="{{ route('home') }}" ><img
                src="{{ asset('assets/rival-neon-white.png') }}" width="130" alt="Rival Neon"></a>
        <ul class="flex items-center font-semibold capitalize 1320px:hidden">
            <div class="relative mx-4 group">
                <span class="flex items-center category">PRODUCTS <img
                        src="https://api.iconify.design/ic:outline-arrow-drop-down.svg?color=%23ffffff" width="28"
                        alt="Carret Down Logo"></span>
                <div
                    class="hidden group-hover:block absolute top-7 right-0 w-[150px] p-2 rounded-lg bg-dark bg-opacity-80 backdrop-blur-lg border border-white/10 text-gray-700">
                    <ul class="flex flex-col w-full text-center text-white">
                        <a class="text-[15px] p-2 mb-1 container border-b border-white/10 flex items-center"
                            href="{{ route('products') }}" title="Purchase Neon Signs">NEON SIGNS</a>
                        <a class="text-[15px] p-2 container flex items-center" href="{{ route('lightboxes') }}"
                            title="Purchase Anime Lightboxes">ANIME LIGHTBOX</a>
                    </ul>
                </div>
            </div>
            <a class="mx-4" href="{{ route('create-design') }}">DESIGN YOUR NEON SIGN</a>
            <a class="mx-4" href="{{ route('free.mockup') }}">GET FREE MOCKUP & QUOTE</a>
            <div class="relative mx-4 group">
                <span class="flex items-center category">CATEGORIES <img
                        src="https://api.iconify.design/ic:outline-arrow-drop-down.svg?color=%23ffffff" width="28"
                        alt="Carret Down Logo"></span>
                <div
                    class="hidden group-hover:block absolute top-7 w-[310px] right-0 p-2 rounded-lg bg-white text-gray-800">
                    <div class="grid w-full grid-cols-2 gap-3 p-2">
                        @foreach ($categories as $item)
                            <a class="container px-3 py-2 font-semibold bg-gray-100 rounded-lg h-fit"
                                href="{{ route('category.search', $item->slug) }}">{{ $item->name }}</a>
                        @endforeach
                    </div>
                </div>
            </div>
            <div class="relative mx-4 group">
                <span class="flex items-center category">SUPPORT <img
                        src="https://api.iconify.design/ic:outline-arrow-drop-down.svg?color=%23ffffff" width="28"
                        alt="Carret Down Logo"></span>
                <div
                    class="hidden group-hover:block absolute top-7 right-0 w-[120px] p-2 rounded-lg bg-dark bg-opacity-80 backdrop-blur-lg border border-white/10 text-gray-700">
                    <ul class="flex flex-col w-full text-center text-white">
                        <a rel="nofollow"
                            class="text-[15px] p-1 mb-1 container border-b border-white/10 flex items-center"
                            target="_blank" href="https://wa.me/16476165799"><img
                                src="https://api.iconify.design/logos:whatsapp-icon.svg?color=%23ffd402" class="mr-2"
                                width="20" alt="Social Media Icon">Whatsapp</a>
                        <a rel="nofollow" class="text-[15px] p-1 container flex items-center" target="_blank"
                            href="https://m.me/100095082327532"><img
                                src="https://api.iconify.design/logos:messenger.svg?color=%23121212" class="mr-2"
                                width="20" alt="Social Media Icon">Facebook</a>
                    </ul>
                </div>
            </div>
            <a href="{{ route('carts') }}" class="relative">
                <img src="https://api.iconify.design/ion:md-basket.svg?color=%23ffffff" width="30" alt="Cart">
                <span
                    class="bg-white absolute -top-3 h-[20px] w-[20px] flex items-center justify-center text-[10px] right-0 p-[2px] font-bold px-[5px] rounded-full text-black">{{ $itemsCount }}</span>
            </a>
        </ul>
        <div class="hidden font-semibold 1320px:block">
            <div class="flex items-center">
                <div class="relative mx-4 group 650px:hidden">
                    <span class="flex items-center category">PRODUCTS <img
                            src="https://api.iconify.design/ic:outline-arrow-drop-down.svg?color=%23ffffff" width="28"
                            alt="Carret Down Logo"></span>
                    <div
                        class="hidden group-hover:block absolute top-7 right-0 w-[150px] p-2 rounded-lg bg-dark bg-opacity-80 backdrop-blur-lg border border-white/10 text-gray-700">
                        <ul class="flex flex-col w-full text-center text-white">
                            <a class="text-[15px] p-2 mb-1 container border-b border-white/10 flex items-center"
                                href="{{ route('products') }}" title="Purchase Neon Signs">NEON SIGNS</a>
                            <a class="text-[15px] p-2 container flex items-center" href="{{ route('lightboxes') }}"
                                title="Purchase Anime Lightboxes">ANIME LIGHTBOX</a>
                        </ul>
                    </div>
                </div>
                <a class="mr-6 text-base 650px:hidden" title="RivalNeon Cart" href="{{ route('free.mockup') }}">GET FREE
                    MOCKUP &
                    QUOTE</a>
                <div x-data="{open: false}">
                    <div x-on:click="open = true" class="p-2 bg-white rounded-full cursor-pointer">
                        <img width="25"
                            src="https://api.iconify.design/material-symbols:format-align-right-rounded.svg?color=%23000000"
                            alt="Align image">
                    </div>
                    <div class="fixed overflow-y-scroll top-0 left-0 max-w-[340px] w-full h-screen bg-white backdrop-blur-lg z-50"
                        x-show="open" x-on:click.self="open = !open" x-cloak>
                        <div class="flex justify-end w-full p-2 cursor-pointer">
                            <img width="40" x-on:click="open = false"
                                src="https://api.iconify.design/gridicons:cross-circle.svg?color=%23e12d2d"
                                alt="Align image">
                        </div>
                        <ul class="flex flex-col px-3 font-semibold text-black">
                            <a class="mb-3 text-lg" href="{{ route('home') }}">Home</a>
                            <a class="mb-3 text-lg" title="RivalNeon Neon Signs"
                                href="{{ route('products') }}">Products</a>
                            <a class="mb-3 text-lg" title="RivalNeon Neon Signs"
                                href="{{ route('lightboxes') }}">LightBoxes</a>
                            <a class="mb-3 text-lg" title="Create You own Neon Design"
                                href="{{ route('create-design') }}">Design Your Own</a>
                            <a class="mb-3 text-lg" title="Request your neon sign" href="{{ route('free.mockup') }}">GET
                                FREE MOCKUP & QUOTE</a>
                            <div class="relative mb-2" x-data="{toggle: false}">
                                <span class="flex items-center p-2 bg-gray-200 cursor-pointer category" x-on:click="toggle = 
                                !toggle">Categories <img
                                        src="https://api.iconify.design/ic:outline-arrow-drop-down.svg?color=%23000000"
                                        width="28" alt="Carret Down Logo"></span>
                                <div class="flex flex-col font-normal" x-show="toggle">
                                    @foreach ($categories as $item)
                                        <a class="p-1"
                                            href="{{ route('category.search', $item->slug) }}">{{ $item->name }}</a>
                                    @endforeach
                                </div>
                            </div>
                            <div class="relative mt-3 mb-3">
                                <a class="flex items-center mb-2" href="https://wa.me/16476165799" target="_blank"><img
                                        src="https://api.iconify.design/logos:whatsapp-icon.svg?color=%23ffd402"
                                        class="mr-2" width="30" alt="Social Media Icon">Whatsapp</a>
                                <a class="flex items-center" href="https://m.me/100095082327532" target="_blank"><img
                                        src="https://api.iconify.design/logos:messenger.svg?color=%23121212"
                                        class="mr-2" width="30" alt="Social Media Icon">Facebook</a>
                            </div>
                            <a href="{{ route('carts') }}" class="flex items-center p-2 bg-black rounded-full w-fit">
                                <img src="https://api.iconify.design/ion:md-basket.svg?color=%23ffffff" width="20"
                                    alt="Cart">
                                <span class="ml-1 text-white">Cart</span>
                                <span
                                    class="px-1 mx-3 text-sm text-black bg-white rounded-full">{{ $itemsCount }}</span>
                            </a>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>