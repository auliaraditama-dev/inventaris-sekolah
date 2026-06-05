<x-app-layout>
    <div class="max-w-6xl mx-auto py-8 space-y-8">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 flex items-center gap-2">
                    <i data-lucide="plus-circle" class="w-6 h-6"></i>
                    Tambah Barang
                </h1>
                <p class="text-gray-500 text-sm">Tambahkan barang inventaris baru ke sistem</p>
            </div>
            <a href="{{ route('items.index') }}"
                class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-lg text-sm flex items-center gap-2">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Kembali
            </a>
        </div>

        <div class="grid lg:grid-cols-3 gap-8">
            <div class="space-y-6">
                <div class="bg-white rounded-2xl shadow p-6 border">
                    <h2 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                        <i data-lucide="info"></i>
                        Informasi
                    </h2>
                    <p class="text-sm text-gray-600 leading-relaxed">
                        Setelah barang dibuat, sistem akan otomatis membuat <b>QR Code</b> yang dapat digunakan untuk
                        proses peminjaman barang.
                    </p>
                </div>

                <div class="bg-white rounded-2xl shadow p-6 border text-center">
                    <h2 class="font-semibold text-gray-700 mb-4 flex items-center justify-center gap-2">
                        <i data-lucide="qr-code"></i>
                        QR Code Preview
                    </h2>
                    <div class="flex justify-center">
                        <div class="bg-gray-100 p-8 rounded-xl text-gray-400 text-sm">
                            QR akan dibuat otomatis
                        </div>
                    </div>
                    <p class="text-xs text-gray-500 mt-3">QR muncul setelah barang dibuat</p>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-white rounded-2xl shadow p-8 border">
                    <h2 class="text-lg font-semibold text-gray-700 mb-6 flex items-center gap-2">
                        <i data-lucide="box"></i>
                        Form Barang Baru
                    </h2>
                    <form action="{{ route('items.store') }}" method="POST" class="space-y-6">
                        @csrf

                        @php
                            $fields = [
                                [
                                    'label' => 'Nama Barang',
                                    'name' => 'name',
                                    'type' => 'text',
                                    'placeholder' => 'Laptop, Proyektor...',
                                ],
                                ['label' => 'SKU', 'name' => 'sku', 'type' => 'text', 'placeholder' => 'BRG-001'],
                                [
                                    'label' => 'Kategori',
                                    'name' => 'category_id',
                                    'type' => 'select',
                                    'options' => $categories,
                                    'placeholder' => 'Pilih Kategori',
                                ],
                                [
                                    'label' => 'Jumlah Stok',
                                    'name' => 'stock',
                                    'type' => 'number',
                                    'placeholder' => '10',
                                    'min' => 0,
                                ],
                                [
                                    'label' => 'Deskripsi Barang',
                                    'name' => 'description',
                                    'type' => 'textarea',
                                    'placeholder' => 'Deskripsi barang...',
                                ],
                            ];
                        @endphp

                        <div class="grid md:grid-cols-2 gap-6">
                            @foreach ($fields as $field)
                                @if ($field['type'] === 'textarea')
                                    <div class="md:col-span-2">
                                        <label class="text-sm text-gray-600">{{ $field['label'] }}</label>
                                        <textarea name="{{ $field['name'] }}" rows="4" placeholder="{{ $field['placeholder'] }}"
                                            class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-indigo-400">{{ old($field['name']) }}</textarea>
                                        @error($field['name'])
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @elseif($field['type'] === 'select')
                                    <div class="mb-6">
                                        <label for="{{ $field['name'] }}"
                                            class="block text-sm font-medium text-gray-700 mb-1">
                                            {{ $field['label'] }}
                                        </label>

                                        <div class="relative pb-16">
                                            <select id="{{ $field['name'] }}" name="{{ $field['name'] }}"
                                                class="w-full border rounded-xl px-3 py-2 mt-1 bg-white text-gray-700 shadow-s focus:ring-2 focus:ring-indigo-400 focus:outline-none transition duration-150 {{ $errors->has($field['name']) ? 'border-red-500 focus:ring-red-400' : 'border-gray-300' }}">

                                                <option value="">
                                                    {{ $field['placeholder'] ?? '-- Pilih --' }}
                                                </option>

                                                @foreach ($field['options'] as $option)
                                                    <option value="{{ $option->id }}"
                                                        {{ old($field['name'], $field['value'] ?? '') == $option->id ? 'selected' : '' }}>
                                                        {{ $option->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        @error($field['name'])
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @else
                                    <div>
                                        <label class="text-sm text-gray-600">{{ $field['label'] }}</label>
                                        <input type="{{ $field['type'] }}" name="{{ $field['name'] }}"
                                            value="{{ old($field['name']) }}"
                                            placeholder="{{ $field['placeholder'] }}"
                                            @if (isset($field['min'])) min="{{ $field['min'] }}" @endif
                                            class="w-full border rounded-lg px-3 py-2 mt-1 focus:ring-2 focus:ring-indigo-400">
                                        @error($field['name'])
                                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @endif
                            @endforeach
                        </div>

                        <div class="flex gap-3 pt-4">
                            <button type="submit"
                                class="bg-indigo-500 hover:bg-indigo-600 text-white px-3 sm:px-5 py-2 rounded-lg flex items-center justify-center gap-1 sm:gap-2">
                                <i data-lucide="save" class="w-4 h-4"></i>
                                <span class="text-[10px] sm:text-sm">Simpan</span><span class="hidden sm:inline">
                                    Barang</span>
                            </button>
                            <a href="{{ route('items.index') }}"
                                class="bg-gray-500 hover:bg-gray-600 text-white px-3 sm:px-5 py-2 rounded-lg flex items-center justify-center gap-1 sm:gap-2">
                                <i data-lucide="x-circle" class="w-4 h-4"></i>
                                <span class="text-[10px] sm:text-sm">Batal</span><span class="hidden sm:inline">
                                    Proses</span>
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
