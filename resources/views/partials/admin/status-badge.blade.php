@props(['status' => null, 'label' => null])

@php
    $normalized = is_string($status) ? strtoupper(trim($status)) : $status;
    $tone = match ($normalized) {
        'COMPLETED', 'DELIVERED', 'SUCCESS', 'PUBLISHED', 'ACTIVE', true, 1 => 'success',
        'PENDING', 'CONFIRMED', 'PROCESSING', 'SHIPPING', 'DRAFT' => 'pending',
        'CANCELLED', 'FAILED', 'INACTIVE', 'LOCKED', false, 0 => 'failed',
        default => 'neutral',
    };
@endphp

<span {{ $attributes->class(['badge-table', $tone]) }}>{{ $label ?? $status }}</span>
