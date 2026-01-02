<div class="container welcome-wrapper">
    <div class="row">
        <div class="col-6 margin-bottom">
            <% if $SubTitle %>
                <h2>$SubTitle</h2>
            <% end_if %>
            <% if $Content %>
                $Content
            <% end_if %>
        </div>
        <div class="col-6 margin-bottom">
            $ContactForm
        </div>
    </div>
</div>
<div class="container content-full-width">
    <div class="row">
        <div class="col-12">
            <% if $Latitude && $Longitude %>
                <div id="map" style="width:100%; height:400px;"></div>
                <script async defer src="https://maps.googleapis.com/maps/api/js?key=$GoogleMapsApiKey"></script>
                <script>
                    function initMap() {
                        const position = {
                            lat: parseFloat("$Latitude"),
                            lng: parseFloat("$Longitude")
                        };

                        const map = new google.maps.Map(document.getElementById('map'), {
                            center: position,
                            zoom: $MapZoom
                        });

                        new google.maps.Marker({
                            position: position,
                            map: map
                        });
                    }
                    window.addEventListener('load', initMap);
                </script>
            <% end_if %>
        </div>
    </div>
</div>
