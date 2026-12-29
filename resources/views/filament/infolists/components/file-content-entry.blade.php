<?php

declare(strict_types=1);
?>
<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry">
    {{-- pre: una riga del log per riga, non un unico paragrafo. --}}
    <pre class="overflow-auto whitespace-pre-wrap text-xs max-h-96">{{ $getState() }}</pre>
</x-dynamic-component>
