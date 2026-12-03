@props([
    'user',
    'size' => null,
])

{{-- Without a photo, everyone gets one of the printed inks, always the same one. --}}
<flux:avatar
    :src="$user->avatarUrl()"
    :name="$user->name"
    :initials="$user->initials()"
    :size="$size"
    circle
    {{ $attributes->class([
        'font-bold!',
        'bg-brand-600! text-white!' => $user->id % 4 === 0,
        'bg-signal! text-white!' => $user->id % 4 === 1,
        'bg-ballpoint! text-white!' => $user->id % 4 === 2,
        'bg-[#e5a823]! text-brand-950!' => $user->id % 4 === 3,
    ]) }}
/>
