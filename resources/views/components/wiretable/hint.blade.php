@props(['text' => null])

{{-- A "?" that says what something means: a header's `hint` draws one, and it can sit anywhere else
     (a cell, a label). It opens on hover with a mouse, on keyboard focus and on a tap, and closes on
     leaving, on Escape or on a click elsewhere. Hovering counts for a mouse alone: a tap also fires a
     pointer leaving at once, which shut it. The text is moved to <body> and anchored to the "?", as
     the row menu, so a table that scrolls does not clip it. Without text it draws nothing. --}}
@if (filled($text))
<span x-data="{ open: false }" {{ $attributes->class('wtb-hint') }} x-on:keydown.escape="open = false" x-on:click.outside="open = false"><button type="button" x-ref="hint" class="wtb-hint-trigger" aria-label="{{ $text }}" x-on:pointerenter="$event.pointerType === 'mouse' && (open = true)" x-on:pointerleave="$event.pointerType === 'mouse' && (open = false)" x-on:focus="open = true" x-on:blur="open = false" x-on:click.prevent.stop="open = true"><svg class="wtb-hint-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 5.25h.008v.008H12v-.008Z" /></svg></button><template x-teleport="body"><span x-cloak x-show="open" x-anchor.bottom.offset.6="$refs.hint" role="tooltip" class="wtb-hint-panel">{{ $text }}</span></template></span>
@endif
