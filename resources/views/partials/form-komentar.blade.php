@php($aktif = (int) old('parent_id') === (int) $induk)
<form method="POST" action="{{ route('ideas.komentar', $idea->slug) }}" class="mb-3">
    @csrf
    @if ($induk)
        <input type="hidden" name="parent_id" value="{{ $induk }}">
    @endif
    <textarea name="isi" rows="2" maxlength="1000" required aria-label="Isi komentar"
        class="form-control mb-2 @if ($aktif && $errors->has('isi')) is-invalid @endif"
        placeholder="{{ $induk ? 'Tulis balasan...' : 'Tulis komentar...' }}">{{ $aktif ? old('isi') : '' }}</textarea>
    @if ($aktif)
        @error('isi')
            <div class="text-danger small mb-2">{{ $message }}</div>
        @enderror
    @endif
    <button class="btn btn-sm btn-primary">Kirim</button>
</form>
