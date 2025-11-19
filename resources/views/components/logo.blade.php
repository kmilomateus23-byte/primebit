@props([
    'primaryColor' => null,
    'secondaryColor' => null,
    'showSymbol' => true,
    'showText' => true,
])

<div class="flex flex-col items-center justify-center">

    @if($showSymbol)
        <img 
            src="{{ asset('logo.jpg') }}" 
            alt="Logo"
            class="w-24 h-24 object-contain"
        >
    @endif

    @if($showText)
       
        </span>
    @endif

</div>
