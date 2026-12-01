@php($onDark = (bool) ($light ?? false))
<img
    class="brand-mark-img{{ $onDark ? ' brand-mark-img--chip' : '' }}"
    src="{{ asset('images/educity-logo.png') }}"
    alt="EDUCITY — International Education Pvt. Ltd."
/>
