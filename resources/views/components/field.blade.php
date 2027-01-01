@props([
    'name',
    'label',
    'type' => 'text',
    'value' => null,
    'required' => false,
    'rows' => 3,
    'options' => [],
    'placeholder' => null,
    'hint' => null,
])

@php
    $id = $attributes->get('id', $name);
    $hasError = $errors->has($name);
    $describedBy = trim(
        ($hint ? $id.'-hint' : '').' '.($hasError ? $id.'-error' : '')
    );

    $fieldClasses = [
        'mt-1.5 block w-full rounded-lg border bg-white px-3 py-2.5 text-base text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-2',
        $hasError
            ? 'border-red-400 focus:border-red-600 focus:ring-red-600/20'
            : 'border-stone-300 focus:border-emerald-700 focus:ring-emerald-700/20',
    ];
@endphp

<div {{ $attributes->only('class')->class(['space-y-1']) }}>
    <label for="{{ $id }}" class="block text-sm font-medium text-slate-800">
        {{ $label }}
        @if ($required)
            <span class="text-red-700" aria-hidden="true">*</span>
        @endif
    </label>

    @if ($type === 'textarea')
        <textarea
            id="{{ $id }}"
            name="{{ $name }}"
            rows="{{ $rows }}"
            @if ($required) required @endif
            @if ($hasError) aria-invalid="true" @endif
            @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->except(['id', 'class'])->class($fieldClasses) }}
        >{{ old($name, $value) }}</textarea>
    @elseif ($type === 'select')
        <select
            id="{{ $id }}"
            name="{{ $name }}"
            @if ($required) required @endif
            @if ($hasError) aria-invalid="true" @endif
            @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->except(['id', 'class'])->class($fieldClasses) }}
        >
            @if ($placeholder !== null)
                <option value="">{{ $placeholder }}</option>
            @endif
            @foreach ($options as $optionValue => $optionLabel)
                <option
                    value="{{ $optionValue }}"
                    @selected((string) old($name, $value) === (string) $optionValue)
                >
                    {{ $optionLabel }}
                </option>
            @endforeach
        </select>
    @else
        <input
            id="{{ $id }}"
            name="{{ $name }}"
            type="{{ $type }}"
            @if ($type !== 'password') value="{{ old($name, $value) }}" @endif
            @if ($placeholder !== null) placeholder="{{ $placeholder }}" @endif
            @if ($required) required @endif
            @if ($hasError) aria-invalid="true" @endif
            @if ($describedBy !== '') aria-describedby="{{ $describedBy }}" @endif
            {{ $attributes->except(['id', 'class'])->class($fieldClasses) }}
        >
    @endif

    @if ($hint)
        <p id="{{ $id }}-hint" class="text-xs text-slate-500">{{ $hint }}</p>
    @endif

    @error($name)
        <p id="{{ $id }}-error" class="text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
