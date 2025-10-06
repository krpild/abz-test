<div>
    @includeIf(data_get($setUp, 'footer.includeViewOnTop'))
    @if (filled(data_get($setUp, 'footer.perPage')) &&
            count(data_get($setUp, 'footer.perPageValues')) > 1 &&
            blank(data_get($setUp, 'footer.pagination')))
        <footer
                class="{{ theme_style($theme, 'footer.footer', 'mt-50 pb-1 w-100 align-items-end px-1 d-flex flex-wrap justify-content-sm-center justify-content-md-between') }}"
        >
            
            <div class="col-auto overflow-auto mt-2 mt-sm-0 w-full" style="width: 100%">
                @if (method_exists($this->records, 'links'))
                    {!! $this->records->links(data_get($theme, 'root') . '.pagination', [
                        'recordCount' => data_get($setUp, 'footer.recordCount'),
                    ]) !!}
                @endif
            </div>
            
        </footer>
    @endif

    @if (filled(data_get($setUp, 'footer.pagination')))
        <footer>
            <div style="width: 100%">
            @if (method_exists($this->records, 'links'))
                {!! $this->records->links(data_get($setUp, 'footer.pagination'), [
                    'recordCount' => data_get($setUp, 'footer.recordCount'),
                ]) !!}
            @endif
            </div>
        </footer>
    @endif

    @includeIf(data_get($setUp, 'footer.includeViewOnBottom'))
</div>
