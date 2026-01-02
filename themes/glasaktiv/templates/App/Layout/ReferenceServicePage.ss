<div class="container">
    <div class="row margin-bottom">
        <div class="col-12 text-align-center">
            <form method="get" action="{$Link}" id="search-form" class="search-form">
                <div class="search-input-wrapper">
                    <input
                        id="search-field"
                        type="text"
                        name="Search"
                        value="$SearchQuery"
                        placeholder="Suchen"
                        class="search-input"
                    >
                    <button type="submit" class="search-button">
                        <i class="fas fa-magnifying-glass"></i>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
<section id="results">
    <div class="row margin-bottom">
        <% loop $getRowsForList($paginatedReferenceServicePages, $IsDynamicRows, $MaxPerRow) %>
            <% loop $Row %>
                <a href="$Item.Link" class="$Col<% if $Up.Up.IsDynamicRows && $IsLastGlobal && $IsOddGlobal %> col-dynamic-responsive <% end_if %> preview-image-wrapper image-wrapper image-wrapper-animate display-block">
                    <div class="preview-image-content">
                        <h2>$Item.TITLE</h2>
                        <% if $Item.PreviewContent %>
                            <p>$Item.PreviewContent</p>
                        <% else_if $Item.Content %>
                            <p>$Item.Content.LimitCharacters(100)</p>
                        <% end_if %>
                    </div>
                    <picture>
                        <source media="(min-width: 950px)" srcset="$Item.getHeaderImageOrFallback.Image.FocusFill(1250,950).Link">
                        <source media="(min-width: 550px)" srcset="$Item.getHeaderImageOrFallback.Image.FocusFill(950,750).Link">
                        <img src="$Item.getHeaderImageOrFallback.Image.FocusFill(750,550).Link" <% if $Item.getHeaderImageOrFallback.ImageSeoTitle %>alt="$Item.getHeaderImageOrFallback.ImageSeoTitle"<% end_if %>>
                    </picture>
                </a>
            <% end_loop %>
        <% end_loop %>
    </div>

    <% if $paginatedReferenceServicePages.MoreThanOnePage %>
        <nav id="pagination" class="pagination margin-bottom">
            <% if $paginatedReferenceServicePages.NotFirstPage %>
                <a href="$paginatedReferenceServicePages.FirstLink" class="pagination__arrow ajax-page">«</a>
            <% end_if %>
            <% if $paginatedReferenceServicePages.PrevLink %>
                <a href="$paginatedReferenceServicePages.PrevLink" class="pagination__arrow ajax-page">‹</a>
            <% end_if %>
            <% loop $paginatedReferenceServicePages.Pages(6) %>
                <% if $CurrentBool %>
                    <span class="pagination__page is-active">$PageNum</span>
                <% else %>
                    <a href="$Link" class="pagination__page ajax-page">$PageNum</a>
                <% end_if %>
            <% end_loop %>
            <% if $paginatedReferenceServicePages.NextLink %>
                <a href="$paginatedReferenceServicePages.NextLink" class="pagination__arrow ajax-page">›</a>
            <% end_if %>
            <% if $paginatedReferenceServicePages.NotLastPage %>
                <a href="$paginatedReferenceServicePages.LastLink" class="pagination__arrow ajax-page">»</a>
            <% end_if %>
        </nav>
    <% end_if %>
</section>


<script>
    document.addEventListener("DOMContentLoaded", function() {
        const resultsContainer = document.querySelector("#results");
        const searchForm = document.querySelector("#search-form");

        function fetchResults(url, push = true) {
            fetch(url)
                .then(res => res.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, "text/html");
                    const newResults = doc.querySelector("#results");
                    const newSearchValue = doc.querySelector("#search-field")?.value || '';

                    if (newResults) {
                        resultsContainer.innerHTML = newResults.innerHTML;
                    }

                    // Suchfeld wieder befüllen
                    document.querySelector("#search-field").value = newSearchValue;

                    // URL in History aktualisieren
                    if (push) {
                        history.pushState({ url: url }, '', url);
                    }
                })
                .catch(err => console.error(err));
        }

        // Pagination-Links
        resultsContainer.addEventListener("click", function(e) {
            const link = e.target.closest(".ajax-page");
            if (!link) return;
            e.preventDefault();
            fetchResults(link.href);
        });

        // Suchformular
        searchForm.addEventListener("submit", function(e) {
            e.preventDefault();
            const url = new URL(this.action, window.location.origin);
            const formData = new FormData(this);
            formData.forEach((value, key) => url.searchParams.set(key, value));
            fetchResults(url.toString());
        });

        // Browser Back / Forward
        window.addEventListener("popstate", function(e) {
            if (e.state?.url) {
                fetchResults(e.state.url, false); // push=false → nur laden, nicht neuen State setzen
            }
        });
    });
</script>
