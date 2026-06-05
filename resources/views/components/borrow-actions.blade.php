@props(['borrow'])

<div class="flex justify-center gap-2">
    @if ($borrow->status === 'pending')
        <form method="POST" action="{{ route('borrows.approve', $borrow->id) }}">
            @csrf
            @method('PATCH')
            <button
                class="flex items-center gap-1 px-3 py-1 text-xs bg-green-500 text-white rounded hover:bg-green-600 transition">
                <i data-lucide="check"></i> Approve
            </button>
        </form>
    @endif

    @if ($borrow->status === 'borrowed')
        <form method="POST" action="{{ route('borrows.return', $borrow->id) }}">
            @csrf
            @method('PATCH')
            <button
                class="flex items-center gap-1 px-3 py-1 text-xs bg-blue-500 text-white rounded hover:bg-blue-600 transition">
                <i data-lucide="rotate-ccw"></i> Return
            </button>
        </form>
    @endif
</div>
