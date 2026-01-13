@props(['id', 'name', 'type' => 'text', 'class' => '', 'value' => '', 'required' => false, 'autofocus' => false, 'autocomplete' => ''])

<input {{ $attributes->merge([
    'id' => $id,
    'name' => $name,
    'type' => $type,
    'class' => 'mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 ' . $class,
    'value' => $value,
    'required' => $required,
    'autofocus' => $autofocus,
    'autocomplete' => $autocomplete
]) }}>
