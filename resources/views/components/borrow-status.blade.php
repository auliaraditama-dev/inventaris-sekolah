@props(['status'])

@if ($status == 'pending')
    <span class="flex items-center gap-1 text-xs bg-gray-200 text-gray-700 px-2 py-1 rounded">
        <i data-lucide="clock" class="w-3 h-3"></i> Pending
    </span>
@elseif ($status == 'borrowed')
    <span class="flex items-center gap-1 text-xs bg-yellow-200 text-yellow-800 px-2 py-1 rounded">
        <i data-lucide="package" class="w-3 h-3"></i> Dipinjam
    </span>
@else
    <span class="flex items-center gap-1 text-xs bg-green-200 text-green-800 px-2 py-1 rounded">
        <i data-lucide="check-circle" class="w-3 h-3"></i> Selesai
    </span>
@endif
