@if (session('status'))
    <div role="status" class="rounded-xl border border-[#b8d5ca] bg-[#edf5f1] px-4 py-3 text-sm font-medium text-[#27695f]">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div role="alert" class="rounded-xl border border-[#f1d0c5] bg-[#fbede7] px-4 py-3 text-sm text-[#a9563e]">
        <p class="font-semibold">Vui lòng kiểm tra lại thông tin.</p>
        <ul class="mt-1 list-inside list-disc">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
