<x-filament-panels::page>

    <div class="max-w-3xl mx-auto bg-white shadow rounded-xl p-6">

       

        <p class="text-gray-500 mb-6">
            Send updates and announcements to all subscribers.
        </p>

        <form wire:submit="send">

            {{ $this->form }}

            <div class="mt-6">
                <x-filament::button type="submit" size="lg">
                    Send Newsletter
                </x-filament::button>
            </div>

        </form>

    </div>

</x-filament-panels::page>
