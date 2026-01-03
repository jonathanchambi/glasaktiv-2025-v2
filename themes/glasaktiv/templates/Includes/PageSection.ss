<% loop $PageSectionObjects %>
    <div class="page-section <% if $NoMarginTop %> no-padding<% end_if %> <% if $NoMarginBottom %> no-margin<% end_if %>">
    <div class="page-section-background<% if $GreyBackground %> grey-background<% end_if %>">
        <div class="container <% if $ContentFullWidth %> content-full-width<% end_if %> <% if $FullWidth %> full-width<% end_if %>">
            <% if $SectionTitle %>
                <div class="row">
                    <div class="col-12 text-align-center">
                        <h2>$SectionTitle</h2>
                    </div>
                </div>
            <% end_if %>
             <div class="row">
                <div class="col-12 no-padding">
                    <% if $SectionType == 'ContentBlockObject' %>
                        <% loop $Up.getRowsForList($ContentBlockObjects, $IsDynamicRows, $MaxPerRow) %>
                            <div class="row">
                                <% loop $Row %>
                                    <div class="$Col<% if $Up.Up.IsDynamicRows && $IsLastGlobal && $IsOddGlobal %> col-dynamic-responsive <% end_if %> break-words">
                                        <% if $Item.Title %>
                                            <h2>$Item.Title</h2>
                                        <% end_if %>
                                        <% if $Item.Content %>
                                            $Item.Content
                                        <% end_if %>
                                     </div>
                                 <% end_loop %>
                            </div>
                        <% end_loop %>
                    <% else_if $SectionType == 'FeatureItemObject' %>
                        <div class="row">
                            <% loop $Up.getRowsForList($FeatureItemObjects, $IsDynamicRows, $MaxPerRow) %>
                                <% loop $Row %>
                                    <div class="$Col<% if $Up.Up.IsDynamicRows && $IsLastGlobal && $IsOddGlobal %> col-dynamic-responsive <% end_if %> feature-item text-align-center break-words">
                                        <% if $Item.Icon %>
                                            <p>
                                                <img src="$Item.Icon.Image.URL" alt="$Item.Icon.Title" class="feature-icon">
                                            </p>
                                        <% end_if %>
                                        <% if $Item.Title %>
                                            <h2>$Item.Title</h2>
                                        <% end_if %>
                                        <% if $Item.Content %>
                                            <p>$Item.Content</p>
                                        <% end_if %>
                                    </div>
                                <% end_loop %>
                            <% end_loop %>
                        </div>
                    <% else_if $SectionType == 'PageBlockObject' %>
                        <div class="row">
                            <% loop $Up.getRowsForList($PageBlockObjects, $IsDynamicRows, $MaxPerRow) %>
                                <% loop $Row %>
                                    <a href="$Item.Page.Link" class="$Col<% if $Up.Up.IsDynamicRows && $IsLastGlobal && $IsOddGlobal %> col-dynamic-responsive <% end_if %> preview-image-wrapper image-wrapper image-wrapper-animate display-block">
                                        <div class="preview-image-content break-words">
                                            <% if $Item.Page.Title %>
                                                <h2>$Item.Page.Title</h2>
                                            <% end_if %>
                                            <% if $Item.Page.PreviewContent %>
                                                <p>$Item.Page.PreviewContent</p>
                                            <% else_if $Item.Page.Content %>
                                                <p>$Item.Page.Content.LimitCharacters(100)</p>
                                            <% end_if %>
                                        </div>
                                        <picture>
                                            <source media="(min-width: 950px)" srcset="$Item.Page.getHeaderImageOrFallback.Image.FocusFill(1250,950).Link">
                                            <source media="(min-width: 550px)" srcset="$Item.Page.getHeaderImageOrFallback.Image.FocusFill(950,750).Link">
                                            <img src="$Item.Page.getHeaderImageOrFallback.Image.FocusFill(750,550).Link" <% if $Item.Page.getHeaderImageOrFallback.ImageSeoTitle %>alt="$Item.Page.getHeaderImageOrFallback.ImageSeoTitle"<% end_if %>>
                                        </picture>
                                    </a>
                                <% end_loop %>
                            <% end_loop %>
                        </div>
                    <% else_if $SectionType == 'GalleryObject' %>
                       <div class="row">
                            <div class="col-12<% if $ContentFullWidth %> no-padding<% end_if %>">
                                 <div class="row gallery" id="gallery-$ID">
                                    <% loop $Up.getRowsForList($GalleryObjects, $IsDynamicRows, $MaxPerRow) %>$Count
                                        <% loop $Row %>
                                            <a
                                                class="$Col<% if $Up.Up.IsDynamicRows && $IsLastGlobal && $IsOddGlobal %> col-dynamic-responsive <% end_if %>
                                                preview-image-wrapper image-wrapper image-wrapper-animate display-block image-wrapper-display-content"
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
                                        <% end_loop %>
                                    <% end_loop %>
                                </div>
                            </div>
                        </div>
                    <% end_if %>
                </div>
            </div>
        </div>
    </div>
    </div>
<% end_loop %>
