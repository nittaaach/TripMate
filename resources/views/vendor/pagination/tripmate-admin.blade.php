@php
    $pageName = method_exists($paginator, 'getPageName') ? $paginator->getPageName() : 'page';
    $perPageParam = $pageName === 'page'
        ? 'per_page'
        : (str_ends_with($pageName, '_page') ? substr($pageName, 0, -5) . '_per_page' : $pageName . '_per_page');
    $currentPerPage = method_exists($paginator, 'perPage') ? (int) $paginator->perPage() : 10;
    $perPageOptions = \App\Http\Controllers\Controller::PER_PAGE_OPTIONS;
    if (!in_array($currentPerPage, $perPageOptions, true)) {
        $perPageOptions[] = $currentPerPage;
        sort($perPageOptions);
    }
    $totalItems = method_exists($paginator, 'total') ? (int) $paginator->total() : 1;
@endphp

@if ($totalItems > 0)
    @once
        <style>
            .tm-pg-nav {
                display: inline-flex;
                flex-wrap: wrap;
                align-items: center;
                gap: 4px;
                user-select: none;
                font-family: 'Inter', ui-sans-serif, system-ui, sans-serif;
            }
            .tm-pg-perpage-wrap {
                display: inline-flex;
                align-items: center;
                gap: 4px;
                margin-right: 4px;
            }
            .tm-pg-perpage-label {
                font-size: 10px;
                font-weight: 600;
                color: #777D84;
                white-space: nowrap;
            }
            .tm-pg-select {
                height: 28px;
                padding: 0 22px 0 8px;
                border-radius: 6px;
                background-color: #FFFFFF;
                border: 1px solid #187A5B;
                color: #187A5B;
                font-size: 10px;
                font-weight: 700;
                line-height: 1;
                cursor: pointer;
                outline: none;
                appearance: none;
                -webkit-appearance: none;
                background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 24 24' fill='none' stroke='%23187A5B' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
                background-repeat: no-repeat;
                background-position: right 6px center;
                transition: background-color 0.15s ease, box-shadow 0.15s ease;
            }
            .tm-pg-select:hover,
            .tm-pg-select:focus {
                background-color: #E8F5F1;
                box-shadow: 0 0 0 2px rgba(24, 122, 91, 0.14);
            }
            .tm-pg-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                height: 28px;
                min-width: 26px;
                padding: 0 8px;
                border-radius: 6px;
                background-color: #FFFFFF;
                border: 1px solid rgba(24, 122, 91, 0.55);
                color: #187A5B;
                font-size: 10px;
                font-weight: 600;
                line-height: 1;
                text-decoration: none !important;
                transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
            }
            .tm-pg-btn:hover {
                background-color: #E8F5F1;
                border-color: #187A5B;
                color: #006045;
            }
            .tm-pg-btn.is-nav {
                border-color: #187A5B;
            }
            .tm-pg-btn.is-active {
                background-color: #E8F5F1;
                border: 1.5px solid #187A5B;
                color: #006045;
                font-weight: 700;
            }
            .tm-pg-btn.is-disabled {
                background-color: #FFFFFF;
                border-color: rgba(24, 122, 91, 0.28);
                color: rgba(119, 125, 132, 0.65);
                cursor: not-allowed;
            }
            .tm-pg-icon {
                font-size: 13px !important;
                line-height: 1 !important;
            }
        </style>
        <script>
            window.tmChangePerPage = function (selectEl, perPageParam, pageParam) {
                const url = new URL(window.location.href);
                url.searchParams.set(perPageParam, selectEl.value);
                url.searchParams.set(pageParam, '1');
                window.location.href = url.toString();
            };
        </script>
    @endonce

    <nav role="navigation" aria-label="Navigasi Halaman" class="tm-pg-nav">
        {{-- Per-Page Dropdown (5 - 100) on the Left of Sebelumnya --}}
        <div class="tm-pg-perpage-wrap">
            <span class="tm-pg-perpage-label">Tampilkan</span>
            <select aria-label="Jumlah data per halaman"
                    class="tm-pg-select"
                    onchange="window.tmChangePerPage(this, '{{ $perPageParam }}', '{{ $pageName }}')">
                @foreach ($perPageOptions as $opt)
                    <option value="{{ $opt }}" @selected($currentPerPage === (int) $opt)>{{ $opt }}</option>
                @endforeach
            </select>
        </div>

        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span aria-disabled="true" aria-label="Sebelumnya" class="tm-pg-btn is-disabled">
                <span class="material-symbols-outlined tm-pg-icon">chevron_left</span>
                <span style="margin-left: 2px;">Sebelumnya</span>
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Sebelumnya" class="tm-pg-btn is-nav">
                <span class="material-symbols-outlined tm-pg-icon">chevron_left</span>
                <span style="margin-left: 2px;">Sebelumnya</span>
            </a>
        @endif

        {{-- Pagination Elements --}}
        @if (isset($elements) && is_iterable($elements))
            @foreach ($elements as $element)
                @if (is_string($element))
                    <span aria-disabled="true" class="tm-pg-btn is-disabled">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page" class="tm-pg-btn is-active">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" aria-label="Halaman {{ $page }}" class="tm-pg-btn">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach
        @else
            <span aria-current="page" class="tm-pg-btn is-active">{{ $paginator->currentPage() }}</span>
        @endif

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Berikutnya" class="tm-pg-btn is-nav">
                <span style="margin-right: 2px;">Berikutnya</span>
                <span class="material-symbols-outlined tm-pg-icon">chevron_right</span>
            </a>
        @else
            <span aria-disabled="true" aria-label="Berikutnya" class="tm-pg-btn is-disabled">
                <span style="margin-right: 2px;">Berikutnya</span>
                <span class="material-symbols-outlined tm-pg-icon">chevron_right</span>
            </span>
        @endif
    </nav>
@endif
