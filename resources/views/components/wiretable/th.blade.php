@props(['hide' => null, 'shrink' => false, 'truncate' => false, 'actions' => false, 'align' => null, 'sortable' => null, 'sort' => '', 'direction' => '', 'method' => 'sortBy', 'hint' => null])

{{-- `hide`: the breakpoint from which the column shows (sm, md, lg, xl). `shrink`: as wide as
     its content. `truncate`: the column takes its share of the table's width and cuts what does
     not fit, instead of growing with its contents; it goes on the cells too, since in a table
     the widest cell of a column decides how wide the column is. `actions`: the narrow last column, its label for screen readers only.
     `align="right"`: figures and amounts. `sortable`: the key the Livewire component's
     `sortBy()` (or `method`) takes; with the component's `sort` and `direction`, the header is a
     button showing the order it is in. `hint`: what the column holds, behind a "?" beside the
     header's text; it opens on hover, on focus and on a tap (a click keeps it open, a click
     elsewhere or Escape closes it), and it sits outside the sort button, never inside it. A header
     without one renders as it always did: no wrapper, no whitespace (the wrapper is echoed, since
     Blade does not read an `@if` glued to the `@endif` before it). --}}
@php($hinted = filled($hint) && ! $actions)
<th {{ $attributes->class([
    'wtb-th',
    'wtb-actions' => $actions,
    'wtb-shrink' => $shrink || $actions,
    'wtb-truncate' => $truncate,
    'wtb-right' => $align === 'right',
    'wtb-from-'.$hide => in_array($hide, ['sm', 'md', 'lg', 'xl'], true),
]) }} @if ($sortable) aria-sort="{{ $sort === $sortable ? ($direction === 'asc' ? 'ascending' : 'descending') : 'none' }}" @endif>{!! $hinted ? '<span class="wtb-th-hinted">' : '' !!}@if ($actions)<span class="wtb-sr-only">{{ $slot->isEmpty() ? __('wiretables::table.actions') : $slot }}</span>@elseif ($sortable)<button type="button" wire:click="{{ $method }}('{{ $sortable }}')" @class(['wtb-sort', 'wtb-sorted' => $sort === $sortable])>{{ $slot }}@if ($sort !== $sortable)<svg class="wtb-sort-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 15 12 18.75 15.75 15m-7.5-6L12 5.25 15.75 9" /></svg>@elseif ($direction === 'asc')<svg class="wtb-sort-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 10.5 12 3m0 0 7.5 7.5M12 3v18" /></svg>@else<svg class="wtb-sort-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 13.5 12 21m0 0-7.5-7.5M12 21V3" /></svg>@endif</button>@else{{ $slot }}@endif<x-wiretable.hint :text="$hinted ? $hint : null" />{!! $hinted ? '</span>' : '' !!}</th>
