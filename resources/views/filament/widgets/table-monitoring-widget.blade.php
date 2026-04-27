<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">
            Monitoring Meja
        </x-slot>

        {{-- Summary Stats --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <x-filament::card>
                <div class="text-center">
                    <div class="text-3xl font-bold text-success-600">{{ $availableCount }}</div>
                    <div class="text-sm text-gray-600 mt-1">Tersedia</div>
                </div>
            </x-filament::card>
            <x-filament::card>
                <div class="text-center">
                    <div class="text-3xl font-bold text-danger-600">{{ $occupiedCount }}</div>
                    <div class="text-sm text-gray-600 mt-1">Digunakan</div>
                </div>
            </x-filament::card>
            <x-filament::card>
                <div class="text-center">
                    <div class="text-3xl font-bold text-primary-600">{{ $totalCount }}</div>
                    <div class="text-sm text-gray-600 mt-1">Total Meja</div>
                </div>
            </x-filament::card>
            <x-filament::card>
                <div class="text-center">
                    <div class="text-3xl font-bold text-warning-600">{{ $activeOrders }}</div>
                    <div class="text-sm text-gray-600 mt-1">Order Aktif</div>
                </div>
            </x-filament::card>
        </div>

        {{-- Tables Grid --}}
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
            @foreach($tables as $table)
                <div class="p-4 rounded-lg border-2 {{ $table->isAvailable() ? 'border-success-500 bg-success-50' : 'border-danger-500 bg-danger-50' }}">
                    <div class="text-center">
                        <div class="text-2xl font-bold mb-2">
                            <x-filament::icon
                                :alias="$table->isAvailable() ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle'"
                                :icon="$table->isAvailable() ? 'heroicon-o-check-circle' : 'heroicon-o-x-circle'"
                                class="w-8 h-8 mx-auto {{ $table->isAvailable() ? 'text-success-600' : 'text-danger-600' }}"
                            />
                        </div>
                        <div class="text-xl font-bold">Meja {{ $table->nomor_meja }}</div>
                        <div class="mt-2">
                            <x-filament::badge
                                :color="$table->isAvailable() ? 'success' : 'danger'"
                            >
                                {{ $table->isAvailable() ? 'Tersedia' : 'Digunakan' }}
                            </x-filament::badge>
                        </div>
                        @if($table->activeOrder)
                            <div class="mt-2 text-xs text-gray-600">
                                Order #{{ $table->activeOrder->id }}
                            </div>
                            <div class="mt-1 text-xs font-semibold">
                                Rp {{ number_format($table->activeOrder->total, 0, ',', '.') }}
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
