<footer class="w-full px-4 text-white bg-dark">
    <div class="max-w-7xl m-auto py-[60px] grid grid-cols-2 gap-6 border-b border-white/10 475px:grid-cols-1">
        <div class="flex flex-col">
            <img src="{{ asset('assets/rival-neon.png') }}" width="148" alt="RivalNeon icon">
            <p class="py-3 mb-3 text-sm border-b border-white/5">Welcome to RivalNeon, your one-stop-shop for buying and
                creating custom neon signs. We offer a wide variety of pre-made neon signs for purchase, as well as the
                option to create your own personalized neon sign</p>
            <address class="flex items-center mb-3"><img class="mr-2"
                    src="https://api.iconify.design/material-symbols:add-location-alt-rounded.svg?color=%23dbdbdb"
                    width="25" alt="Address Icon"> L6T 2K5, Brampton, ON, Canada, Ontario</address>
            <address class="flex items-center mb-3"><img class="mr-2"
                    src="https://api.iconify.design/mdi:gmail.svg?color=%23dbdbdb" width="25" alt="Address Icon">
                contact@rivalneon.com</address>
            <ul class="flex items-center">
                <a class="mr-4" href="https://www.instagram.com/rivalneons" rel="nofollow" target="_blank"><img
                        src="https://api.iconify.design/skill-icons:instagram.svg?color=%23f91a1a" width="25"
                        alt="Social Media Icon"></a>

                <a class="mr-4" href="https://www.facebook.com/profile.php?id=100095082327532" rel="nofollow"
                    target="_blank"><img src="https://api.iconify.design/logos:facebook.svg?color=%23f91a1a" width="25"
                        alt="Facebook Icon"></a>

                <a class="mr-4" href="https://www.pinterest.com/mobycarts/" target="_blank" rel="nofollow"><img
                        src="https://api.iconify.design/logos:pinterest.svg?color=%23f72696" width="25"
                        alt="Pinterest"></a>

                <a class="mr-4" href="https://wa.me/16476165799" target="_blank" rel="nofollow"><img
                        src="https://api.iconify.design/logos:whatsapp-icon.svg?color=%23ffd402" width="25"
                        alt="Whatsapp Icon"></a>

                <a class="mr-2" href="https://m.me/100095082327532" target="_blank" rel="nofollow"><img
                        src="https://api.iconify.design/logos:messenger.svg?color=%23121212" width="25"
                        alt="Messenger Icon"></a>
            </ul>

            <ul class="mt-3">
                <a class="mr-2 underline text-main" href="{{ route('terms') }}">Terms of service</a>
                <a class="mr-2 underline text-main" href="{{ route('privacy') }}">Privacy policy</a>
                <a class="underline text-main" href="{{ route('return') }}">Return policy</a>
            </ul>
            <a class="underline text-main" href="{{ route('dmca') }}">DMCA Copyright policy</a>
        </div>
        <div class="text-end 475px:text-start">
            <h3 class="pb-3 mb-3 text-2xl border-b border-white/5">Navigations</h3>
            <ul class="text-gray-200 links">
                <li class="mb-2"><a href="{{ route('f.a.q') }}" rel="nofollow">FAQ</a></li>
                <li class="mb-2"><a href="{{ route('home') }}">Home</a></li>
                <li class="mb-2"><a href="{{ route('about') }}">About Us</a></li>
                <li class="mb-2"><a href="{{ route('products') }}">Products</a></li>
                <li class="mb-2"><a href="{{ route('sitemap') }}">Sitemap</a></li>
                <li class="mb-2"><a href="{{ route('create-design') }}">Design Your Neon Sign</a></li>
                <li class="mb-2 font-semibold text-main"><a href="{{ route('free.mockup') }}">Get Free Mockup &
                        Quote</a></li>
            </ul>
        </div>
    </div>
    <p class="py-6 text-center">
        Copyrights &copy; {{ date('Y') }} RivalNeon All Reserved
    </p>
</footer>