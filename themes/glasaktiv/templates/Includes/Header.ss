<header class="image-wrapper margin-bottom">
    <div id="responsive-menu">
        <span></span>
        <span></span>
        <span></span>
    </div>

    <a id="logo" class="display-block" href="$baseURL">
        <img src="$SiteConfig.LogoImage.Link" alt="$SiteConfig.LogoImageSeoTitle">
    </a>
    <div id="nav-header-container">
        <% if $NavigationHeaderLeft.Exists %>
            <nav id="nav-left">
                <ul>
                    <% loop $NavigationHeaderLeft %>
                        <li class="$LinkingMode">
                            <a href="$Link" title="$Title"><span>$MenuTitle</span></a>
                            <!--
                            <% if $Children %>
                                <ul class="sub-navigation">
                                    <% loop $Children %>
                                        <li class="$LinkingMode">
                                            <a href="$Link" title="$Title"><span>$MenuTitle</span></a>
                                        </li>
                                    <% end_loop %>
                                </ul>
                            <% end_if %>-->
                        </li>
                    <% end_loop %>
                </ul>
            </nav>
        <% end_if %>
        <div id="logo-blocker"></div>
        <% if $NavigationHeaderRight.Exists %>
            <nav id="nav-right">
                <ul>
                    <% loop $NavigationHeaderRight %>
                        <li class="$LinkingMode">
                            <a href="$Link" title="$Title"><span>$MenuTitle</span></a>
                        </li>
                    <% end_loop %>
                </ul>
            </nav>
        <% end_if %>
    </div>
    <% if $className == "App\HomePage" %>
        <picture>
            <source media="(min-width: 950px)" srcset="$getHeaderImageOrFallback.Image.FocusFill(1440,600).Link">
            <source media="(min-width: 550px)" srcset="$getHeaderImageOrFallback.Image.FocusFill(950,600).Link">
            <img src="$getHeaderImageOrFallback.Image.FocusFill(750,600).Link" <% if $getHeaderImageOrFallback.ImageSeoTitle %>alt="$getHeaderImageOrFallback.ImageSeoTitle"<% end_if %>>
        </picture>
    <% else  %>
        <picture>
            <source media="(min-width: 950px)" srcset="$getHeaderImageOrFallback.Image.FocusFill(1440,300).Link">
            <source media="(min-width: 550px)" srcset="$getHeaderImageOrFallback.Image.FocusFill(950,300).Link">
            <img src="$getHeaderImageOrFallback.Image.FocusFill(750,300).Link" <% if $getHeaderImageOrFallback.ImageSeoTitle %>alt="$getHeaderImageOrFallback.ImageSeoTitle"<% end_if %>>
        </picture>
    <% end_if %>
    <div class="preview-image-content">
        <div id="title">
            <h1>$title</h1>
            <% if $className == "App\HomePage" %>
                <% if $HeaderContactEmail %>
                    <a class="button" href="mailto:$HeaderContactEmail"><i class="fa-regular fa-envelope"></i>&nbsp;Schreiben Sie Uns</a>
                <% end_if %>
            <% else %>
                <span class="header-breadcrumb">
                    <% with $Home %>
                        <a href="$Link">$MenuTitle</a>&nbsp;<i class="fa-solid fa-angles-right"></i>
                    <% end_with %>
                    <% if $Parent %>
                        &nbsp;<a href="$Parent.Link">$Parent.MenuTitle</a>&nbsp;<i class="fa-solid fa-angles-right"></i>
                    <% end_if %>
                    <span>$Title</span>
                </span>
            <% end_if %>
        </div>
    </div>
</header>
