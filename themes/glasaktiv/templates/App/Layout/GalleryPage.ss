<div class="row gallery" id="gallery-$ID">
    <% loop $getRowsForList($GalleryObjects, $IsDynamicRows, $MaxPerRow) %>
        <% loop $Row %>
            <div class="$Col<% if $Up.Up.IsDynamicRows && $IsLastGlobal && $IsOddGlobal %> col-dynamic-responsive <% end_if %> margin-bottom">
                <a
                    class="preview-image-wrapper image-wrapper image-wrapper-animate display-block image-wrapper-display-content"
                    href="$Item.Image.ScaleWidth(1240).Link"
                    data-pswp-width="$Item.Image.ScaleWidth(1240).Width"
                    data-pswp-height="$Item.Image.ScaleWidth(1240).Height"
                >
                    <div class="preview-image-content break-words">
                        <% if $Item.Title %>
                            <h2>$Item.Title</h2>
                        <% end_if %>
                        <% if $Item.Content %>
                            <p>$Item.Content</p>
                        <% end_if %>
                    </div>
                    <div class="pswp-caption-content break-words">
                        <% if $Item.Title %>
                            <strong>$Item.Title</strong>
                        <% end_if %>
                        <% if $Item.Content %>
                            <p>$Item.Content</p>
                        <% end_if %>
                    </div>
                    <picture>
                        <source media="(min-width: 950px)" srcset="$Item.Image.FocusFill(1250,950).Link">
                        <source media="(min-width: 550px)" srcset="$Item.Image.FocusFill(950,750).Link">
                        <img src="$Item.Image.FocusFill(750,550).Link" <% if $Item.ImageSeoTitle %>alt="$Item.ImageSeoTitle"<% end_if %>>
                    </picture>
                </a>
            </div>
        <% end_loop %>
    <% end_loop %>
</div>
