<x-layout.app title="Parfums" heading="Parfum Management">
    <div class="space-y-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-4xl font-semibold tracking-tight text-[#111827]">Parfums</h1>
                <p class="mt-2 text-sm text-black/55">Simple CRUD table for parfum data.</p>
            </div>
            <a href="{{ route('parfums.create') }}" class="btn rounded-xl border-0 bg-black text-white hover:bg-neutral-800">Add Parfum</a>
        </div>

        <div class="overflow-hidden rounded-2xl border border-black/10 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="table">
                    <thead class="text-black">
                        <tr>
                            <th>Name</th>
                            <th>Brand</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th class="text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($parfums as $parfum)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <div class="avatar">
                                            <div class="h-12 w-12 rounded-xl bg-neutral-100">
                                                @if (!empty($parfum->image_url))
                                                    <img src="{{ $parfum->image_url }}" alt="{{ $parfum->name }}" class="h-full w-full object-cover">
                                                @elseif (!empty($parfum->image_path))
                                                    <img src="{{ asset('storage/'.$parfum->image_path) }}" alt="{{ $parfum->name }}" class="h-full w-full object-cover">
                                                @else
                                                    <div class="flex h-full w-full items-center justify-center text-black/35">
                                                        <i class="fa-regular fa-image"></i>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                        <span>{{ $parfum->name ?? '-' }}</span>
                                    </div>
                                </td>
                                <td>{{ $parfum->brand ?? '-' }}</td>
                                <td>
                                    <span class="badge rounded-full border-0 bg-neutral-100 text-black">{{ $parfum->category ?? '-' }}</span>
                                </td>
                                <td>
                                    @if (isset($parfum->price))
                                        Rp {{ number_format($parfum->price, 0, ',', '.') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $parfum->stock ?? 0 }}</td>
                                <td>
                                    <div class="flex justify-end items-center gap-2">
                                        @if (!empty($parfum->link))
                                            <a href="{{ $parfum->link }}" target="_blank" class="btn btn-sm rounded-xl border border-black/10 bg-white text-black hover:bg-neutral-100">
                                                Link
                                            </a>
                                        @endif
                                        <div class="join">
                                            <a href="{{ route('parfums.edit', $parfum) }}" class="btn btn-sm join-item rounded-none border-black/10 bg-white text-black hover:bg-black hover:text-white">
                                                Edit
                                            </a>
                                        <form action="{{ route('parfums.destroy', $parfum) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm join-item rounded-none border-black/10 bg-white text-black hover:bg-black hover:text-white">
                                                Delete
                                            </button>
                                        </form>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-12 text-center text-black/50">No parfum data available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            {{ $parfums->links() }}
        </div>
    </div>
</x-layout.app>
