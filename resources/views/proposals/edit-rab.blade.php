@extends('layouts.dashboard')

@section('content')
<div class="max-w-4xl mx-auto pb-10">
    <div class="pt-4 mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Revisi RAB & Penawaran</h1>
            <p class="text-slate-500 text-sm mt-1">Ke proyek: <span class="font-semibold text-slate-700">{{ $proposal->project->title }}</span></p>
        </div>
        <a wire:navigate href="{{ route('proposals.show', $proposal->id) }}" class="px-4 py-2 bg-white border border-slate-300 text-slate-700 font-bold rounded-xl text-sm hover:bg-slate-50 transition-colors shadow-sm">
            Batal
        </a>
    </div>

    @if(session('error'))
        <div class="bg-red-50 text-red-700 p-4 rounded-xl mb-6 border border-red-200">
            {{ session('error') }}
        </div>
    @endif
    @if ($errors->any())
        <div class="bg-red-50 text-red-700 p-4 rounded-xl mb-6 border border-red-200">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <form id="edit-rab-form" action="{{ route('proposals.update-rab', $proposal->id) }}" method="POST" x-data="rabRevisionForm()" @rab-changed.window="hasChanges = $event.detail.hasChanges">
            @csrf
            @method('PUT')
            <input type="hidden" name="rab_mode" value="builder">

            <div class="p-6 md:p-8 space-y-8">
                
                <!-- Builder -->
                <div>
                    @php
                        $initialRab = [];
                        if ($proposal->rab) {
                            $proposal->rab->load('categories.items');
                            foreach($proposal->rab->categories as $cat) {
                                $items = [];
                                foreach($cat->items as $item) {
                                    $items[] = [
                                        'id' => $item->id,
                                        'name' => $item->name,
                                        'volume' => $item->volume,
                                        'unit' => $item->unit,
                                        'unit_price' => $item->unit_price
                                    ];
                                }
                                $initialRab[] = [
                                    'id' => $cat->id,
                                    'name' => $cat->name,
                                    'items' => $items
                                ];
                            }
                        }
                    @endphp
                    <x-rab-builder :initialData="$initialRab" />
                </div>
            </div>

            <!-- Footer -->
            <div class="px-6 md:px-8 py-5 bg-slate-50 border-t border-slate-200 flex flex-col-reverse md:flex-row justify-end items-center gap-3">
                <a wire:navigate href="{{ route('proposals.show', $proposal->id) }}" class="w-full md:w-auto px-6 py-3 bg-white border border-slate-300 text-slate-700 font-bold rounded-xl text-sm hover:bg-slate-50 transition-colors shadow-sm text-center">Batal</a>
                <button type="button" 
                    @click="showSubmitModal = true"
                    :disabled="!hasChanges"
                    :class="!hasChanges ? 'opacity-50 cursor-not-allowed bg-slate-400 hover:bg-slate-400 shadow-none' : 'bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-600/20'"
                    class="w-full md:w-auto px-8 py-3 text-white font-bold rounded-xl text-sm transition-colors flex items-center justify-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                    Simpan Revisi
                </button>
            </div>

            <!-- Submit Confirmation Modal -->
            <x-modal.confirm 
                showProperty="showSubmitModal" 
                title="Kirim Revisi RAB?"
                iconBgClass="bg-blue-100"
                iconTextClass="text-blue-600">
                <x-slot:icon>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.2 8.4c.5.38.8.97.8 1.6v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V10a2 2 0 0 1 .8-1.6l8-6a2 2 0 0 1 2.4 0l8 6Z"/><path d="m22 10-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 10"/></svg>
                </x-slot:icon>
                
                <p class="mb-3 text-slate-600">Apakah Anda sudah yakin dengan rincian anggaran yang direvisi ini?</p>
                <div class="bg-amber-50 border border-amber-200 text-amber-800 p-3 rounded-xl text-sm mb-2">
                    <strong class="block mb-1">Perhatian!</strong>
                    Setelah revisi dikirim, <strong>akses revisi akan otomatis terkunci kembali</strong>. Anda tidak akan bisa mengubahnya lagi kecuali pemilik proyek membuka aksesnya.
                </div>
                
                <x-slot:actions>
                    <button type="submit" form="edit-rab-form" class="w-full sm:w-auto px-5 py-2.5 text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 rounded-xl transition-colors shadow-sm flex items-center justify-center gap-2">
                        Ya, Kirim Revisi Sekarang
                    </button>
                </x-slot:actions>
            </x-modal.confirm>
        </form>
    </div>
</div>

<script>
function rabRevisionForm() {
    return {
        hasChanges: false,
        showSubmitModal: false
    }
}
</script>
@endsection
