@php
    $statusColors = [
        'pending' => 'bg-gray-200 text-gray-700',
        'borrowed' => 'bg-yellow-200 text-yellow-800',
        'returned' => 'bg-green-200 text-green-800',
    ];
    $statusIcons = [
        'pending' => 'clock',
        'borrowed' => 'package',
        'returned' => 'check-circle',
    ];
    $amountColors =
        $borrowItem->amount <= 2 ? 'bg-red-500' : ($borrowItem->amount <= 5 ? 'bg-yellow-500' : 'bg-green-500');
@endphp

@if (!$isMobile)
    <tr class="hover:bg-indigo-50 transition duration-200">
        <td class="px-4 py-3 font-medium">{{ $borrow->user->name ?? '-' }}</td>
        <td class="px-4 py-3">{{ $borrowItem->item->name ?? 'Barang dihapus' }}</td>
        <td class="px-4 py-3 text-center">
            <span class="px-2 py-1 text-xs rounded text-white {{ $amountColors }}">{{ $borrowItem->amount }}</span>
        </td>
        <td class="px-4 py-3 text-center">
            <span
                class="flex items-center justify-center gap-1 text-xs px-2 py-1 rounded {{ $statusColors[$borrow->status] ?? 'bg-gray-200 text-gray-700' }}">
                <i data-lucide="{{ $statusIcons[$borrow->status] ?? 'help-circle' }}" class="w-3 h-3"></i>
                {{ ucfirst($borrow->status ?? '-') }}
            </span>
        </td>
        <td class="px-4 py-3">{{ optional($borrow->borrowed_at)->format('d M Y') ?? '-' }}</td>
        <td class="px-4 py-3">{{ optional($borrow->returned_at)->format('d M Y') ?? '-' }}</td>
        <td class="px-4 py-3 text-center">
            <div class="flex justify-center gap-2">
                @if (in_array(auth()->user()->role, ['admin', 'staff']))
                    @if ($borrow->status === 'pending')
                        <form method="POST" action="{{ route('borrows.approve', $borrow->id) }}">
                            @csrf @method('PATCH')
                            <button
                                class="px-3 py-1 text-xs bg-green-500 text-white rounded flex items-center gap-1 hover:bg-green-600 transition">
                                <i data-lucide="check"></i> Approve
                            </button>
                        </form>
                    @elseif($borrow->status === 'borrowed')
                        <form method="POST" action="{{ route('borrows.return', $borrow->id) }}">
                            @csrf @method('PATCH')
                            <button
                                class="px-3 py-1 text-xs bg-blue-500 text-white rounded flex items-center gap-1 hover:bg-blue-600 transition">
                                <i data-lucide="rotate-ccw"></i> Return
                            </button>
                        </form>
                    @endif
                @endif
            </div>
        </td>
    </tr>
@else
    <div class="p-4 space-y-2 border-b">
        <p class="text-sm font-medium text-gray-800">{{ $borrowItem->item->name ?? '-' }}</p>
        <div class="flex justify-between text-xs text-gray-500">
            <span>Jumlah: {{ $borrowItem->amount }}</span>
            <span>{{ optional($borrow->borrowed_at)->format('d M') ?? '-' }}</span>
        </div>
        <div class="flex justify-between items-center">
            <span
                class="px-2 py-1 text-xs rounded text-white
            {{ $borrow->status === 'pending' ? 'bg-gray-500' : ($borrow->status === 'borrowed' ? 'bg-yellow-500' : 'bg-green-500') }}">
                {{ ucfirst($borrow->status ?? '-') }}
            </span>
            <span class="text-xs text-gray-400">{{ optional($borrow->returned_at)->format('d M') ?? '-' }}</span>
        </div>
    </div>
@endif
