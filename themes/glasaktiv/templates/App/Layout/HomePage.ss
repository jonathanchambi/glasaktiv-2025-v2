<% include PageSection %>

<% if $TitleMeineGlasdusche || $ContentMeineGlasdusche || $ImageMeineGlasdusche %>

    <% if $TitleMeineGlasdusche %>
        <div class="container welcome-wrapper">
            <div class="margin-bottom">
                <div class="row">
                    <div class="col-12 text-align-center break-words">
                        <h2 class="welcome-title">$TitleMeineGlasdusche</h2>
                    </div>
                </div>
                <div class="row">
                    <% if $ImageMeineGlasdusche %>
                        <div class="col-4">
                            <p>
                                <img
                                    src="$ImageMeineGlasdusche.ScaleWidth(550).Link"
                                    <% if $ImageSeoTitleMeineGlasdusche %>alt="$ImageSeoTitleMeineGlasdusche"<% end_if %>
                                />
                            </p>
                        </div>
                    <% end_if %>
                    <% if $ContentMeineGlasdusche %>
                        <div class="col-8 break-words">
                            <p>$ContentMeineGlasdusche</p>
                            <a href="$LinkMeineGlasdusche" target="_blank" class="button">Weiterlesen</a>
                        </div>
                    <% end_if %>
                </div>
            </div>
        </div>

    <% end_if %>
<% end_if %>
