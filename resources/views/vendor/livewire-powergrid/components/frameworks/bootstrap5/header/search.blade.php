<div
    class="col-12"
    style="text-align: right;"
>
    <label class="col-12 col-sm-8">
        @if (data_get($setUp, 'header.searchInput'))
            <div class="input-group w-full" style="justify-content: flex-end">
                <span class="input-group-text" style="border: none; background-color: transparent">
                    Search: 
                </span>
                <input
                    wire:model.live.debounce.600ms="search"
                    type="text"
                    class="{{ theme_style($theme, 'searchBox.input') }}"
                    style=""
                    placeholder="{{ trans('livewire-powergrid::datatable.placeholders.search') }}"
                >
            </div>
        @endif
    </label>
</div>
