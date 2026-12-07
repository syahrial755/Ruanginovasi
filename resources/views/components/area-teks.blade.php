@props(['nama', 'label', 'nilai' => null, 'wajib' => true])

<div class="mb-3">
    <label for="{{ $nama }}" class="form-label">{{ $label }}</label>
    <textarea id="{{ $nama }}" name="{{ $nama }}"
        {{ $attributes->class(['form-control', 'is-invalid' => $errors->has($nama)]) }} @required($wajib)>{{ old($nama, $nilai) }}</textarea>
    @error($nama)
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
