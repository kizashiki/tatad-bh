<x-layouts.public title="House rules">
    <main>
        <section class="bg-[#f1f4f0] py-14">
            <div class="mx-auto max-w-7xl px-5 lg:px-8">
                <div class="eyebrow">Community guidelines</div>
                <h1 class="section-title mt-3">House rules</h1>
                <p class="section-copy mt-3">Simple guidelines to keep our shared home safe, clean, and peaceful. Please read them before applying.</p>
            </div>
        </section>
        <section class="mx-auto max-w-7xl px-5 py-14 lg:px-8">
            @include('partials.rules-list', ['rules' => $rules])
            <div class="mt-10"><a href="{{ route('rooms.index') }}" class="btn btn-primary">Browse available rooms <x-icon name="arrow" /></a></div>
        </section>
    </main>
</x-layouts.public>
