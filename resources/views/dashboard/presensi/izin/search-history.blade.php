@if ($data->isEmpty())
    <div role="alert" class="alert alert-warning my-5 rounded-2xl">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 shrink-0 stroke-current text-white" fill="none" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
        <span class="text-white font-medium">Tidak Ada Data Izin / Sakit</span>
    </div>
@else
    <div class="flex flex-col gap-3 my-5">
        @foreach ($data as $item)
            @php
                \Carbon\Carbon::setLocale('id');
                $tanggal = \Carbon\Carbon::parse($item->tanggal_pengajuan)->translatedFormat('l, d F Y');
            @endphp
            <div class="bg-slate-50 rounded-r-xl border-l-4 {{ $item->status == 'I' ? 'border-emerald-500' : 'border-yellow-400' }} p-4 shadow-sm flex flex-col justify-center">
                <div class="flex justify-between items-center mb-2">
                    <h4 class="font-bold text-slate-800 text-sm md:text-base">{{ $tanggal }}</h4>
                    @if ($item->status_approved == 0)
                        <span class="px-2 py-1 bg-slate-200 text-slate-600 rounded-md text-xs font-semibold">Pending</span>
                    @elseif ($item->status_approved == 1)
                        <span class="px-2 py-1 bg-emerald-100 text-emerald-600 rounded-md text-xs font-semibold">Disetujui</span>
                    @elseif ($item->status_approved == 2)
                        <span class="px-2 py-1 bg-emerald-100 text-emerald-600 rounded-md text-xs font-semibold">Ditolak</span>
                    @endif
                </div>
                <div class="text-xs md:text-sm text-slate-600 font-medium">
                    <span class="inline-block flex items-center justify-start gap-2">
                        @if ($item->status == "I")
                            <i class="ri-survey-line text-emerald-500 text-xl"></i>
                            <span class="text-slate-800 font-bold">Izin</span>
                        @elseif ($item->status == "S")
                            <i class="ri-hospital-line text-yellow-500 text-xl"></i>
                            <span class="text-slate-800 font-bold">Sakit</span>
                        @endif
                    </span>
                </div>
                @if($item->keterangan)
                <div class="text-xs md:text-sm text-slate-500 mt-2 italic shadow-inner bg-slate-100 p-2 rounded">
                    "{{ $item->keterangan }}"
                </div>
                @endif
            </div>
        @endforeach
    </div>
@endif
