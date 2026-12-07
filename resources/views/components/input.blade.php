@props(['nama', 'label', 'type' => 'text', 'nilai' => null, 'wajib' => true])

<div class="mb-3">
    <label for="{{ $nama }}" class="form-label">{{ $label }}</label>
    <input id="{{ $nama }}" name="{{ $nama }}" type="{{ $type }}"
        @if (! in_array($type, ['password', 'file'])) value="{{ old($nama, $nilai) }}" @endif
        {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($nama)]) }} @required($wajib)>
    @error($nama)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
