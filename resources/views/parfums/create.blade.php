<x-layout.app title="Create Parfum" heading="Create Parfum">
    <div class="space-y-8">
        <div>
            <h1 class="text-4xl font-semibold tracking-tight text-[#111827]">Add Parfum</h1>
            <p class="mt-2 text-sm text-black/55">Create a new parfum item with a cleaner daisyUI form layout.</p>
        </div>

        <x-parfum-form :action="route('parfums.store')" button="Save Parfum" />
    </div>
</x-layout.app>
