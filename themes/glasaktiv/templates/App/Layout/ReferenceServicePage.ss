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

        // --------------------------
        // Loading Spinner
        // --------------------------
        const spinner = document.createElement("div");
        spinner.id = "loading-spinner";
        spinner.style.position = "fixed";
        spinner.style.top = "50%";
        spinner.style.left = "50%";
        spinner.style.transform = "translate(-50%, -50%)";
        spinner.style.border = "6px solid #f3f3f3";
        spinner.style.borderTop = "6px solid #31B5DF";
        spinner.style.borderRadius = "50%";
        spinner.style.width = "70px";
        spinner.style.height = "70px";
        spinner.style.animation = "spin 1s linear infinite";
        spinner.style.zIndex = "9999";
        spinner.style.display = "none";
        document.body.appendChild(spinner);

        const style = document.createElement("style");
        style.innerHTML = `
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }`;

        document.head.appendChild(style);

        function showSpinner() {
            spinner.style.display = "block";
        }

        function hideSpinner() {
            spinner.style.display = "none";
        }

        function fetchResults(url, push = true) {
            showSpinner();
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

                    document.querySelector("#search-field").value = newSearchValue;

                    if (push) {
                        history.pushState({ url: url }, '', url);
                    }

                    hideSpinner();
                })
                .catch(err => {
                    console.error(err);
                    hideSpinner();
                });
        }

        // Pagination-Links
        resultsContainer.addEventListener("click", function(e) {
            const link = e.target.closest(".ajax-page");
            if (!link) return;
            e.preventDefault();
            fetchResults(link.href);
        });

        // Searchformular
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
                fetchResults(e.state.url, false);
            }
        });
    });
</script>
