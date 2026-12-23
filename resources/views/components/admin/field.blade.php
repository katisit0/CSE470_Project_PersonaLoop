@props(['name', 'label', 'value' => null, 'type' => 'text', 'options' => null, 'hint' => null])

@php($current = old($name, $value))

<div>
    <x-input-label :for="$name" :value="$label" class="mb-1" />

    @if ($options)
        <select id="{{ $name }}" name="{{ $name }}" {{ $attributes }}>
            @foreach ($options as $key => $text)
                <option value="{{ $key }}" @selected($current == $key)>{{ $text }}</option>
            @endforeach
        </select>
    @elseif ($type === 'textarea')
        <textarea id="{{ $name }}" name="{{ $name }}" rows="3" {{ $attributes }}>{{ $current }}</textarea>
    @else
        <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" @unless (in_array($type, ['file', 'password'])) value="{{ $current }}" @endunless {{ $attributes }}>
    @endif

    @if ($hint)
        <p class="mt-1 text-sm text-gray-400">{{ $hint }}</p>
    @endif

    <x-input-error :messages="$errors->get($name)" class="mt-1" />
</div>
