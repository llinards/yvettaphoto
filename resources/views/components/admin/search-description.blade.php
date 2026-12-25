@props(['automatic'])

<flux:textarea wire:model="search_description" rows="3" class="max-w-2xl" label="Apraksts Google meklētājam" :placeholder="$automatic"
               description="Viens vai divi teikumi, ko cilvēki redz meklēšanas rezultātos. Pelēkais teksts izveidots automātiski. Raksti šeit tikai tad, ja vēlies citu."/>
