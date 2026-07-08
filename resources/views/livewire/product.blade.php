<section class="w-full px-4">
    <div class="max-w-6xl m-auto py-[50px]">
        <div wire:loading wire:target="checkout" class="fixed left-[45%] bottom-3">
            <div class="flex items-center p-6 text-white bg-black rounded-lg"><img src="https://api.iconify.design/svg-spinners:ring-resize.svg?color=%23ffffff" alt="Loading Icon"> <span class="ml-2">Processing...</span></div>
        </div>
        
        @if ($total_price != 0)
            <span class="fixed z-10 p-3 text-4xl font-semibold text-gray-800 rounded-lg bg-main bottom-3 w-fit left-3"><span class="text-2xl">$</span>{{ $total_price }}</span>
        @endif

        @if (session('success'))
            <x-success class="bottom-[85px]" :message="session('success')" />
        @endif

        <div wire:loading wire:target='clickPay'>
            <x-processing class="bottom-[85px]" message="Processing..." />
        </div>
        

        @foreach ($product as $item)
            <div class="grid grid-cols-2 gap-3 m-auto mb-6 overflow-hidden rounded-lg 890px:grid-cols-1 890px:max-w-lg">
                <div class="w-full">
                    <img data-src="{{ asset('storage/'.$item->image) }}" class="w-full lazyload rounded-lg mb-3 890px:h-[450px] 890px:object-cover" loading="lazy" alt="Buy {{ $item->name }}" title="Buy {{ $item->name }}">
                    {{-- <img class="mt-3 890px:hidden" src="{{ asset('assets/colors.png') }}" title="RivalNeon signs colors" alt="Colors selection"> --}}
                    <a href="https://www.trustpilot.com/review/Rivalneon.com" title="Rival Neon TrustPilot reviews" target="_blank" rel="nofollow" class="py-3 mb-6 bg-gray-100 rounded-lg">
                        <img class="max-w-[80%] w-full m-auto" src="{{ asset('assets/Rival-neon-trustpilot-reviews.png') }}" alt="Rival Neon TrustPilot reviews">
                    </a>
                    <a href="https://www.etsy.com/shop/RivalNeons" title="Rival Neon Etsy reviews" target="_blank" rel="nofollow" class="py-3 mb-3 bg-gray-100 rounded-lg">
                        <img class="max-w-[80%] w-full m-auto" src="{{ asset('assets/Rival-neon-etsy-reviews.png') }}" alt="Rival Neon Etsy reviews">
                    </a>
                </div>
                <div class="bottom-0 left-0 w-full p-6 overflow-y-scroll bg-light h-fit 870px:max-h-fit">
                    <h1 class="mb-3 text-3xl font-bold text-white capitalize">{{ $product[0]->name }}</h1>
                    <div class="flex mb-3">
                        <button class="w-full py-2 rounded-lg border border-white/10 px-3 text-white @if ($setting == 'purchase') bg-main @endif" wire:click="$set('setting', 'purchase')">
                            Purchase
                        </button>
                        <button class="w-full py-2 ml-2 rounded-lg border border-white/10 px-3 text-white @if ($setting == 'install') bg-main @endif" wire:click="$set('setting', 'install')">
                            Installation?
                        </button>
                    </div>
                    @if ($setting == "purchase")
                        <h3 class="mb-1 font-semibold text-white">Select size <span class="text-main">(Step#01)</span></h3>
                        <div class="flex flex-wrap mb-4">
                            @foreach ($categories as $cat)
                                <span wire:click="$set('category', '{{ $cat->name }}')" class="text-sm cursor-pointer py-1 px-3 rounded-full border @if ($category == $cat->name)
                                    border-main
                                @else
                                    border-white/10
                                @endif m-1 text-white">{{ $cat->name }}</span>
                            @endforeach
                            <span wire:click="$set('category', 'custom')" class="px-3 py-1 m-1 text-sm text-white border rounded-full cursor-pointer border-white/10">Custom</span>
                        </div>
                        @error('category')
                            <p class="mb-2 text-red-600">{{ $message }}</p>
                        @enderror
                        <h3 class="font-semibold text-white">Neon Sign color <span class="text-main">(Step#02)</span></h3>
                        @if ($item->category->name != "RGB")
                            <p class="mb-3 text-sm text-gray-300">Same means that the neon sign color will be identical to that in the image.</p>
                        @else
                            <p class="mb-3 text-sm text-gray-300">If you select a color other than RGB, the neon sign will not have RGB lighting.</p>
                        @endif
                        <div class="flex flex-wrap items-center mb-4">
                            @if ($item->category->name != "RGB")
                                <span wire:click="$set('color_selected', 'Same')" class="p-1 px-3 m-1 border 
                                @if ($color_selected == 'Same')
                                    border-main
                                @else
                                    border-white/10
                                @endif rounded-full cursor-pointer text-white text-sm">Same</span>
                            @else
                                <span wire:click="$set('color_selected', 'RGB')" class="p-1 px-3 m-1 border 
                                @if ($color_selected == 'RGB')
                                    border-main
                                @else
                                    border-white/10
                                @endif rounded-full cursor-pointer text-white text-sm">RGB</span>
                            @endif
                            @foreach ($colors as $color)
                                <span wire:click="$set('color_selected', '{{ $color }}')" class="h-[15px] w-[15px] p-2 m-1 border-4 
                                @if ($color_selected == $color)
                                    border-main
                                @else
                                    border-transparent
                                @endif rounded-full cursor-pointer" style="background-color: {{ $color }}"></span>
                            @endforeach
                        </div>

                        @error('color_selected')
                            <p class="mb-2 text-red-600">{{ $message }}</p>
                        @enderror

                        <h3 class="mb-1 font-semibold text-white">Email Address <span class="text-main">(Step#03)</span></h3>
                        <input type="text" wire:model.debounce.2000ms="email" placeholder="Contact Email Address" class="w-full px-3 py-2 mt-2 mb-3 text-base leading-8 text-gray-300 transition-colors duration-200 ease-in-out border rounded outline-none bg-dark border-white/10 focus:ring-4 focus:ring-main">
                        @error('email')
                            <p class="mb-2 text-red-600">{{ $message }}</p>
                        @enderror
                        
                        <div class="flex items-center">
                            <button class="w-full px-4 py-3 mb-2 mr-3 font-bold bg-white rounded-md text-dark add_to_cart" wire:click="addToCart('{{ $product[0]->slug }}')" id="add_to_cart">Add To Cart</button>
                            <a href="{{ route('carts') }}" class="w-full px-4 py-3 mb-3 font-bold text-center bg-white rounded-md text-dark">Checkout</a>
                        </div>

                        <button class="w-full p-3 mb-3 text-lg font-semibold text-white bg-indigo-600 rounded-lg" wire:click="clickPay">
                            {{-- <img src="{{ asset('assets/buy-with-stripe-logo.png') }}" class="w-[40%] m-auto" alt="Buy with stripe logo"> --}}
                            Click and Pay Now
                        </button>
                        
                        <p class="text-gray-300">🚚 Estimated Delivery: {{ \Carbon\Carbon::now()->format('d-M-y') }} - {{ \Carbon\Carbon::now()->addDays(5)->format('d-M-y') }}</p>

                        <div class="flex items-center justify-between w-full py-3 mt-2 mb-2 530px:flex-col">
                            <img src="{{ asset('assets/images/payment_cards.png') }}" width="190px" alt="Stripe Payment methods icon">
                            <img src="{{ asset('assets/images/stripe_square_logo.png') }}" width="190px" alt="Powerd by stipe image">
                        </div>
                    @else
                        <video src="{{ asset('videos/neon-sign-unboxing-video.MOV') }}" controls loop autoplay muted class="mb-3"></video>
                        <p class="text-gray-300">🚚 Estimated Delivery: {{ \Carbon\Carbon::now()->format('d-M-y') }} - {{ \Carbon\Carbon::now()->addDays(5)->format('d-M-y') }}</p>
                        <div class="flex items-center justify-between w-full py-3 mt-2 mb-2 530px:flex-col">
                            <img src="{{ asset('assets/images/payment_cards.png') }}" width="190px" alt="Stripe Payment methods icon">
                            <img src="{{ asset('assets/images/stripe_square_logo.png') }}" width="190px" alt="Powerd by stipe image">
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
        <main class="main-body">
            @if ($item->category->name == "RGB")
                <h3>Example of RGB Neon Sign</h3>
                <video title="Example of RGB Neon Signs" src="{{ asset('videos/rgb-neon-sign-example.mp4') }}" controls loop autoplay muted class="w-full mb-4"></video>
            @endif
            {!! $product[0]->body !!}
            <p class="mb-1"><strong>Published at</strong>: <time class="entry-date published" datetime="{{ $product[0]->created_at->tz('UTC')->toAtomString() }}" itemprop="datePublished">{{ $product[0]->created_at->format('M, d Y') }}</time></p>
            @if ($product[0]->created_at != $product[0]->updated_at)
                <p class="mb-3"><strong>Last Updated</strong>: <time class="entry-date published" datetime="{{ $product[0]->updated_at->tz('UTC')->toAtomString() }}" itemprop="datePublished">{{ $product[0]->updated_at->format('M, d Y') }}</time>
            @endif
        </main>
    </div>
    <script>
        document.addEventListener('livewire:load', function (event) {
            Livewire.on('addToCart', () => {
                gtag('event', 'add_to_cart', {
                    'event_category': 'Shopping',
                    'event_action': 'add_to_cart',
                    'event_label': "{{ $product[0]->name }}",
                    'value': {{ number_format($total_price, 2) }}
                });
                gtag('event', 'conversion', {
                    'send_to': 'AW-16465873503/W_pKCJ-8k5YZEN-Uxas9'
                });
            });
        });
    </script>
</section>