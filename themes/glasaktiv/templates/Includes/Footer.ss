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
                    <a href="tel:+15551234567">
                        <i class="fa-solid fa-phone-flip"></i>
                        <span class="right">089 - 234234234</span>
                    </a>
                </div>
                <div class="group margin-bottom-small">
                    <div>
                        <p>
                            <i class="fa-solid fa-globe"></i>
                        </p>
                    </div>
                    <div class="right">
                        <p class="no-margin">Lorem ipsum Lorem ipsum</p>
                        <p class="no-margin">Lorem ipsum Lorem ipsum</p>
                        <p class="no-margin">Lorem ipsum Lorem ipsum</p>
                    </div>
                </div>

            </div>
            <div class="col-4">
                <div class="group margin-bottom-small">
                    <div class="left">
                        <p class="no-margin">Mo:</p>
                    </div>
                    <div class="right">
                        <p class="no-margin">08:00 - 12:00</p>
                        <p class="no-margin">13:00 - 17:00</p>
                    </div>
                </div>

                <div class="group margin-bottom-small">
                    <div class="left">
                        <p class="no-margin">Di:</p>
                    </div>
                    <div class="right">
                        <p class="no-margin">08:00 - 12:00</p>
                        <p class="no-margin">13:00 - 17:00</p>
                    </div>
                </div>

                <div class="group margin-bottom-small">
                    <div class="left">
                        <p>Mi:</p>
                    </div>
                    <div class="right">
                        <p class="no-margin">08:00 - 12:00</p>
                        <p class="no-margin">13:00 - 17:00</p>
                    </div>
                </div>

                <div class="group margin-bottom-small">
                    <div class="left">
                        <p class="no-margin">Do:</p>
                    </div>
                    <div class="right">
                        <p class="no-margin">08:00 - 12:00</p>
                        <p class="no-margin">13:00 - 17:00</p>
                    </div>
                </div>

                <div class="group margin-bottom-small">
                    <div class="left">
                        <p class="no-margin">Fr:</p>
                    </div>
                    <div class="right">
                        <p class="no-margin">08:00 - 12:00</p>
                        <p class="no-margin">13:00 - 17:00</p>
                    </div>
                </div>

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
