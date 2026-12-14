@if ($ok === null)
    <span class="text-slate-400">–</span>
@elseif ($ok)
    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-800">✔ Tercapai</span>
@else
    <span class="inline-flex items-center gap-1 rounded-full bg-red-100 px-2 py-0.5 text-xs font-semibold text-red-800">✖ Belum tercapai</span>
@endif
