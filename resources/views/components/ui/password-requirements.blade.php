@props(['passwordRule'])

@php
    $appliedRules = $passwordRule->appliedRules();
    $requirements = array_filter([
        'min' => $appliedRules['min'] ? $appliedRules['min'].' caractères minimum' : null,
        'uppercase' => $appliedRules['mixedCase'] ? 'Une lettre majuscule' : null,
        'lowercase' => $appliedRules['mixedCase'] ? 'Une lettre minuscule' : null,
        'letters' => $appliedRules['letters'] ? 'Au moins une lettre' : null,
        'number' => $appliedRules['numbers'] ? 'Au moins un chiffre' : null,
        'symbols' => $appliedRules['symbols'] ? 'Au moins un symbole' : null,
    ]);
@endphp

<ul class="mt-3 list-inside list-disc space-y-1.5 text-xs text-ink/65">
    @foreach ($requirements as $label)
        <li>{{ $label }}</li>
    @endforeach
</ul>
