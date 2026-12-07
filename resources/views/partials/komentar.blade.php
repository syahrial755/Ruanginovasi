@foreach ($komentar->get($induk, []) as $item)
    <div class="mt-3">
        <div class="fw-semibold">{{ $item->user->nama }}
            <span class="small text-secondary fw-normal">{{ $item->created_at->diffForHumans() }}</span>
        </div>
        <div class="text-break" style="white-space: pre-line">{{ $item->isi }}</div>
        @can('interaksi', $idea)
            <button type="button" class="btn btn-link btn-sm px-0" data-bs-toggle="collapse" data-bs-target="#balas-{{ $item->id_komentar }}">Balas</button>
            <div class="collapse @if ((int) old('parent_id') === $item->id_komentar) show @endif" id="balas-{{ $item->id_komentar }}">
                @include('partials.form-komentar', ['induk' => $item->id_komentar])
            </div>
        @endcan
        {{-- indentasi dibatasi agar tetap terbaca di ponsel --}}
        <div class="@if (($tingkat ?? 0) < 3) ms-3 ps-2 border-start @endif">
            @include('partials.komentar', ['induk' => $item->id_komentar, 'tingkat' => ($tingkat ?? 0) + 1])
        </div>
    </div>
@endforeach
