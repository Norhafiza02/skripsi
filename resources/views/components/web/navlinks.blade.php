{{-- Nav Links for the customer facing web --}}

<x-nav-link href="{{ route('services') }}" :active="request()->routeIs('services')">
    {{ __('Layanan') }}
</x-nav-link>

<x-nav-link href="{{ route('deals') }}" :active="request()->routeIs('deals')">
    {{ __('Penawaran') }}
</x-nav-link>
{{--
<x-nav-link href="{{ route('manageusers') }}" :active="request()->routeIs('manageusers')">
    {{ __('Manage Users') }}
</x-nav-link> --}}
