<x-client-app-layout>
    <main>
        <!-- 419 Session Expired section start -->
        <section
            data-bg-src="/assets/client/media/images/notFound.png"
            class="min-h-screen flex-center section-py bg-center bg-cover">
            <div class="container text-center text-white">
                <h1
                    class="xl:text-[262px] lg:text-[240px] md:text-[200px] sm:text-[160px] text-[100px] font-poppins font-bold">
                    419</h1>
                <h2 class="text-57 gap-mb-40">{{ __('Your session has expired!') }}</h2>
                <a href="{{ route('login') }}"
                    class="btn bg-slate-400 hover:bg-brown-300 text-white hover:text-slate-900 inline-flex items-center gap-2">
                    {{ __('Back to Login') }}
                    <i class="ph ph-arrow-circle-right icon-24"></i>
                </a>
                {{-- reload button --}}
                <a href="javascript:window.location.reload()"
                    class="btn bg-slate-400 hover:bg-brown-300 text-white hover:text-slate-900 inline-flex items-center gap-2">
                    {{ __('Reload') }}
                    <i class="ph ph-arrow-circle-right icon-24"></i>
                </a>
            </div>
        </section>
        <!-- 419 Session Expired section end -->
    </main>
</x-client-app-layout>
