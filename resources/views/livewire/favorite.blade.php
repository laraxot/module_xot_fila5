<?php

declare(strict_types=1);
?>
<div>
    <button type="button" class="card-fav-icon position-relative z-index-40" @if ($fav)style="background-color:#d60021"@endif wire:click="update()" :aria-pressed="@js((bool) $fav)">
        <svg class="svg-icon text-white active">
            <use xlink:href="#heart-1"> </use>
        </svg>
    </button>
</div>
