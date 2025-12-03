@props([
    'label' => '',
    'name' => '',
    'options' => [],
    'value' => '',
    'required' => false,
    'displayField' => null, // field untuk ditampilkan, default nama
])

<div class="form-group">
    <label for="{{ $name }}">
        {{ $label }}
        @if($required)
            <span class="required-badge">Wajib</span>
        @endif
    </label>
    <select name="{{ $name }}" id="{{ $name }}" class="custom-select @error($name) is-invalid @enderror" {{ $required ? 'required' : '' }}>
        <option value="" hidden>Pilih {{ $label }}</option>
        @foreach($options as $option)
            <option value="{{ $option->id }}" {{ old($name, $value) == $option->id ? 'selected' : '' }}>
                {{ $displayField ? $option->$displayField : ($option->nama ?? $option->nama_jurusan ?? 'Option') }}
            </option>
        @endforeach
    </select>

    @error($name)
    <div class="error-message">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        {{ $message }}
    </div>
    @enderror
</div>