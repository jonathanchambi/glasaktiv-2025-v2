<footer>
    <div class="container">
        <div class="row">
            <div class="col-4">
                <div class="group margin-bottom-small">
                    <a href="mailto:someone@example.com">
                        <i class="fa-regular fa-envelope"></i>
                        <span class="right">info@glasaktiv.de</span>
                    </a>
                </div>
                <div class="group margin-bottom-small">
                    <a href="tel:$getPhoneNumberTel('+49 (0)8123 989 220')">
                        <i class="fa-solid fa-phone-flip"></i>
                        <span class="right">+49 (0)8123 989 220</span>
                    </a>
                </div>
                <div class="group margin-bottom-small">
                    <div>
                        <p>
                            <i class="fa-solid fa-globe"></i>
                        </p>
                    </div>
                    <div class="right">
                        <p class="no-margin">Grünbacherstraße 29<br>D-85452 Moosinning-<br>Eichenried </p>
                    </div>
                </div>

            </div>
            <div class="col-4">
                <% loop $SiteConfig.Openings %>
                    <div class="group margin-bottom-small">
                        <div class="left">
                            <p class="no-margin">$Day:</p>
                        </div>
                        <div class="right">
                            <p class="no-margin">
                                $OpeningInfos
                            </p>
                        </div>
                </div>
                <% end_loop %>
            </div>
            <div class="col-4">
                <% if $NavigationFooter.Exists %>
                    <ul>
                        <% loop $NavigationFooter %>
                            <li class="$LinkingMode">
                                <a href="$Link" title="$Title"><span>$MenuTitle</span></a>
                            </li>
                        <% end_loop %>
                    </ul>
                <% end_if %>
            </div>
        </div>
    </div>
</footer>
