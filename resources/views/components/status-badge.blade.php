@props(['type' => 'order', 'status'])

@php
    $label = $type === 'payment' ? payment_status_label($status) : order_status_label($status);
    $classes = $type === 'payment' ? payment_status_badge_class($status) : order_status_badge_class($status);
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full border px-2.5 py-0.5 text-xs font-semibold {$classes}"]) }}>
    {{ $label }}
</span>