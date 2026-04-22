@props(['action', 'button', 'parfum' => null, 'method' => null])

@php
    $hasStoredImage = !empty($parfum?->image_path);
    $hasLinkedImage = !empty($parfum?->image_url);
    $savedSource = $parfum->image_source ?? null;
    $imageSource = old('image_source', $savedSource ?: ($hasLinkedImage ? 'link' : 'upload'));
    $previewImage = $hasLinkedImage ? $parfum->image_url : ($hasStoredImage ? asset('storage/'.$parfum->image_path) : null);
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="overflow-hidden rounded-3xl border border-black/10 bg-white shadow-sm" data-image-form>
    @csrf
    @if ($method)
        @method($method)
    @endif

    <div class="grid gap-0 xl:grid-cols-[1.15fr_0.85fr]">
        <div class="space-y-6 p-6 sm:p-8">
            <div class="grid gap-5 md:grid-cols-2">
                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-black">Name</label>
                    <input type="text" name="name" value="{{ old('name', $parfum->name ?? '') }}" placeholder="Enter parfum name" required class="block h-12 w-full rounded-2xl border border-black/10 bg-white px-4 text-sm text-black outline-none transition focus:border-black">
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-black">Brand</label>
                    <input type="text" name="brand" value="{{ old('brand', $parfum->brand ?? '') }}" placeholder="Enter brand" required class="block h-12 w-full rounded-2xl border border-black/10 bg-white px-4 text-sm text-black outline-none transition focus:border-black">
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-semibold text-black">Category</label>
                    <input type="text" name="category" value="{{ old('category', $parfum->category ?? '') }}" placeholder="Enter category" required class="block h-12 w-full rounded-2xl border border-black/10 bg-white px-4 text-sm text-black outline-none transition focus:border-black">
                </div>

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-black">Price</label>
                        <input type="number" step="0.01" name="price" value="{{ old('price', $parfum->price ?? '') }}" placeholder="0" required class="block h-12 w-full rounded-2xl border border-black/10 bg-white px-4 text-sm text-black outline-none transition focus:border-black">
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-semibold text-black">Stock</label>
                        <input type="number" name="stock" value="{{ old('stock', $parfum->stock ?? '') }}" placeholder="0" required class="block h-12 w-full rounded-2xl border border-black/10 bg-white px-4 text-sm text-black outline-none transition focus:border-black">
                    </div>
                </div>

                <div class="space-y-2 md:col-span-2">
                    <label class="block text-sm font-semibold text-black">Product Link</label>
                    <input type="url" name="link" value="{{ old('link', $parfum->link ?? '') }}" placeholder="https://example.com/product" class="block h-12 w-full rounded-2xl border border-black/10 bg-white px-4 text-sm text-black outline-none transition focus:border-black">
                </div>

                <div class="space-y-2 md:col-span-2">
                    <label class="block text-sm font-semibold text-black">Description</label>
                    <textarea name="description" rows="7" placeholder="Write parfum description..." class="block min-h-44 w-full rounded-2xl border border-black/10 bg-white px-4 py-3 text-sm text-black outline-none transition focus:border-black">{{ old('description', $parfum->description ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="border-t border-black/10 bg-neutral-50/70 p-6 sm:p-8 xl:border-l xl:border-t-0">
            <div class="space-y-5">
                <div>
                    <h3 class="text-lg font-semibold text-black">Product Image</h3>
                    <p class="mt-1 text-sm leading-6 text-black/50">Choose upload or image URL. The preview stays fixed so the layout remains stable.</p>
                </div>

                <div class="rounded-[28px] border border-black/10 bg-white p-5">
                    <div class="grid gap-3 sm:grid-cols-2">
                        <label class="flex cursor-pointer items-center justify-between rounded-2xl border px-5 py-4 transition {{ $imageSource === 'upload' ? 'border-black bg-black text-white' : 'border-black/10 bg-white text-black' }}" data-image-option="upload">
                            <span class="text-base font-semibold">Upload</span>
                            <input type="radio" name="image_source" value="upload" class="sr-only" {{ $imageSource === 'upload' ? 'checked' : '' }}>
                            <span class="flex h-6 w-6 items-center justify-center rounded-full border transition {{ $imageSource === 'upload' ? 'border-white/40 bg-white text-black' : 'border-black/10 bg-neutral-50 text-transparent' }}">
                                <span class="h-2.5 w-2.5 rounded-full bg-current"></span>
                            </span>
                        </label>

                        <label class="flex cursor-pointer items-center justify-between rounded-2xl border px-5 py-4 transition {{ $imageSource === 'link' ? 'border-black bg-black text-white' : 'border-black/10 bg-white text-black' }}" data-image-option="link">
                            <span class="text-base font-semibold">Image URL</span>
                            <input type="radio" name="image_source" value="link" class="sr-only" {{ $imageSource === 'link' ? 'checked' : '' }}>
                            <span class="flex h-6 w-6 items-center justify-center rounded-full border transition {{ $imageSource === 'link' ? 'border-white/40 bg-white text-black' : 'border-black/10 bg-neutral-50 text-transparent' }}">
                                <span class="h-2.5 w-2.5 rounded-full bg-current"></span>
                            </span>
                        </label>
                    </div>

                    <div class="mt-5 space-y-5">
                        <div class="space-y-2" data-upload-group>
                            <label class="block text-sm font-semibold text-black">Upload Image</label>
                            <div class="overflow-hidden rounded-2xl border border-black/10 bg-white">
                                <input type="file" name="image" accept="image/*" class="block w-full cursor-pointer px-4 py-3 text-sm text-black outline-none transition file:mr-4 file:rounded-xl file:border-0 file:bg-black file:px-4 file:py-2.5 file:font-medium file:text-white hover:file:bg-neutral-800">
                            </div>
                        </div>

                        <div class="space-y-2" data-link-group>
                            <label class="block text-sm font-semibold text-black">Image URL</label>
                            <input type="url" name="image_url" value="{{ old('image_url', $parfum->image_url ?? '') }}" placeholder="https://example.com/image.jpg" class="block h-14 w-full rounded-2xl border border-black/10 bg-white px-4 text-sm text-black outline-none transition placeholder:text-black/30 focus:border-black">
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-3xl border border-dashed border-black/10 bg-white">
                    <div class="flex h-80 items-center justify-center" data-preview-wrapper>
                        <img
                            src="{{ $previewImage ?? '' }}"
                            alt="{{ $parfum->name ?? 'Preview' }}"
                            class="{{ $previewImage ? '' : 'hidden ' }}h-full w-full object-cover"
                            data-preview-image
                        >
                        <div class="{{ $previewImage ? 'hidden ' : '' }}px-6 text-center text-black/40" data-preview-empty>
                            <i class="fa-regular fa-image text-4xl"></i>
                            <p class="mt-3 text-sm">Image preview</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="flex items-center justify-between border-t border-black/10 px-6 py-5 sm:px-8">
        <a href="{{ route('parfums.index') }}" class="inline-flex h-11 items-center rounded-2xl px-4 text-sm font-medium text-black hover:bg-neutral-100">Back</a>
        <button type="submit" class="inline-flex h-11 items-center rounded-2xl bg-black px-6 text-sm font-semibold text-white hover:bg-neutral-800">{{ $button }}</button>
    </div>
</form>

<script>
    (() => {
        const form = document.querySelector('[data-image-form]');

        if (!form) {
            return;
        }

        const radios = form.querySelectorAll('input[name="image_source"]');
        const uploadGroup = form.querySelector('[data-upload-group]');
        const linkGroup = form.querySelector('[data-link-group]');
        const uploadInput = form.querySelector('input[name="image"]');
        const linkInput = form.querySelector('input[name="image_url"]');
        const uploadOption = form.querySelector('[data-image-option="upload"]');
        const linkOption = form.querySelector('[data-image-option="link"]');
        const uploadIndicator = uploadOption.querySelector('span:last-child');
        const linkIndicator = linkOption.querySelector('span:last-child');
        const previewImage = form.querySelector('[data-preview-image]');
        const previewEmpty = form.querySelector('[data-preview-empty]');
        const initialPreview = previewImage.getAttribute('src');

        const showPreview = (src) => {
            if (!src) {
                previewImage.setAttribute('src', '');
                previewImage.classList.add('hidden');
                previewEmpty.classList.remove('hidden');
                return;
            }

            previewImage.setAttribute('src', src);
            previewImage.classList.remove('hidden');
            previewEmpty.classList.add('hidden');
        };

        const setOptionState = (option, active) => {
            option.classList.toggle('border-black', active);
            option.classList.toggle('bg-black', active);
            option.classList.toggle('text-white', active);
            option.classList.toggle('border-black/10', !active);
            option.classList.toggle('bg-white', !active);
            option.classList.toggle('text-black', !active);
        };

        const setIndicatorState = (indicator, active) => {
            indicator.classList.toggle('border-white/40', active);
            indicator.classList.toggle('bg-white', active);
            indicator.classList.toggle('text-black', active);
            indicator.classList.toggle('border-black/10', !active);
            indicator.classList.toggle('bg-neutral-50', !active);
            indicator.classList.toggle('text-transparent', !active);
        };

        const syncSource = () => {
            const source = form.querySelector('input[name="image_source"]:checked')?.value ?? 'upload';
            const usingUpload = source === 'upload';

            uploadGroup.classList.toggle('hidden', !usingUpload);
            linkGroup.classList.toggle('hidden', usingUpload);

            uploadInput.disabled = !usingUpload;
            linkInput.disabled = usingUpload;

            setOptionState(uploadOption, usingUpload);
            setOptionState(linkOption, !usingUpload);
            setIndicatorState(uploadIndicator, usingUpload);
            setIndicatorState(linkIndicator, !usingUpload);

            if (!usingUpload) {
                showPreview(linkInput.value.trim() || initialPreview);
            } else if (!uploadInput.files.length) {
                showPreview(initialPreview);
            }
        };

        uploadInput.addEventListener('change', () => {
            const file = uploadInput.files?.[0];

            if (!file) {
                showPreview(initialPreview);
                return;
            }

            showPreview(URL.createObjectURL(file));
        });

        linkInput.addEventListener('input', () => {
            if (!linkInput.disabled) {
                showPreview(linkInput.value.trim());
            }
        });

        previewImage.addEventListener('error', () => {
            showPreview('');
        });

        radios.forEach((radio) => {
            radio.addEventListener('change', syncSource);
        });

        syncSource();
    })();
</script>
