<x-layout.app title="Edit Parfum" heading="Edit Parfum">
    <div class="space-y-8">
        <div>
            <h1 class="text-4xl font-semibold tracking-tight text-[#111827]">Edit Parfum</h1>
            <p class="mt-2 text-sm text-black/55">Update parfum data with a minimal daisyUI form.</p>
        </div>

        <x-parfum-form :action="route('parfums.update', $parfum)" :parfum="$parfum" button="Update Parfum" method="PUT" />
    </div>
</x-layout.app>
