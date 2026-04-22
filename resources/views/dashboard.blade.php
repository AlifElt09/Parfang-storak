<x-layout.app title="Dashboard" heading="Admin Dashboard">
    <div class="space-y-8">
        <div>
            <h1 class="text-4xl font-semibold tracking-tight text-[#111827]">Dashboard</h1>
            <p class="mt-2 text-sm text-black/55">Manage your parfum data in a simple admin panel.</p>
        </div>

        <div class="stats w-full bg-white shadow-sm">
            <div class="stat">
                <div class="stat-title text-black/50">Total Parfums</div>
                <div class="stat-value text-black">{{ $totalParfums }}</div>
            </div>
            <div class="stat">
                <div class="stat-title text-black/50">Total Stock</div>
                <div class="stat-value text-black">{{ $totalStock }}</div>
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            <a href="{{ route('parfums.create') }}" class="btn rounded-xl border-0 bg-black text-white hover:bg-neutral-800">Add Parfum</a>
            <a href="{{ route('parfums.index') }}" class="btn rounded-xl border border-black/10 bg-white text-black hover:bg-neutral-100">View All</a>
        </div>

        <div>
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-xl font-semibold text-black">Latest Parfums</h2>
                <a href="{{ route('parfums.index') }}" class="btn btn-ghost rounded-xl text-black">View all</a>
            </div>

            <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
                @forelse ($latestParfums as $parfum)
                    <div class="card border border-black/10 bg-white shadow-sm">
                        <figure class="aspect-[4/3] bg-neutral-100">
                            @if (!empty($parfum->image_url))
                                <img src="{{ $parfum->image_url }}" alt="{{ $parfum->name }}" class="h-full w-full object-cover">
                            @elseif (!empty($parfum->image_path))
                                <img src="{{ asset('storage/'.$parfum->image_path) }}" alt="{{ $parfum->name }}" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full w-full items-center justify-center text-black/35">
                                    <i class="fa-regular fa-image text-4xl"></i>
                                </div>
                            @endif
                        </figure>
                        <div class="card-body">
                            <div class="flex items-start justify-between gap-4">
                                <div>
                                    <h3 class="card-title text-lg text-black">{{ $parfum->name ?? 'Parfum' }}</h3>
                                    <p class="text-sm text-black/50">{{ $parfum->brand ?? '-' }} / {{ $parfum->category ?? '-' }}</p>
                                </div>
                                <span class="badge border-0 bg-neutral-100 text-black">Stock {{ $parfum->stock ?? 0 }}</span>
                            </div>

                            <div class="card-actions items-center justify-between pt-2">
                                <p class="font-semibold text-black">
                                    @if (isset($parfum->price))
                                        Rp {{ number_format($parfum->price, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </p>
                                <div class="flex gap-2">
                                    @if (!empty($parfum->link))
                                        <a href="{{ $parfum->link }}" target="_blank" class="btn btn-sm rounded-xl border border-black/10 bg-white text-black hover:bg-neutral-100">Link</a>
                                    @endif
                                    <a href="{{ route('parfums.edit', $parfum) }}" class="btn btn-sm rounded-xl border-0 bg-black text-white hover:bg-neutral-800">Edit</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="card border border-dashed border-black/15 bg-white md:col-span-2 xl:col-span-3">
                        <div class="card-body items-center py-12 text-center text-black/50">No parfum data yet.</div>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</x-layout.app>
