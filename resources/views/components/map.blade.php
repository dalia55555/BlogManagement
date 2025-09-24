@props([
    'title' => null,
    'class' => '',
    'id' => null,
    'lat' => null,
    'lng' => null,
    'size' => 12,
    'required' => true
    ])

<div class="col-sm-{{ $size }}">
    <div class="form-group">
        <div class="controls">
            <label>{{ $title }}</label>
            <div id="basic-map" class="height-400"></div>

            <input type="hidden" name="lat" id="lat">
            <input type="hidden" name="lng" id="lng">
            @error('lat')
            <span style="color: red">{{ $message }}</span>
            @enderror
            @error('lng')
            <span style="color: red">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>


@push('scripts')
    <script src="https://maps.googleapis.com/maps/api/js?key={{ \App\Models\Setting::where('name', 'map_key')->first()->value ?? config('services.google.maps.api_key') }}"></script>
    <script>
        $(window).on("load", function(){
            initMap();
        });

        var geocoder;
        var map;
        var marker;
        // Initialize and add the map
        function initMap() {
            // The location of Uluru
            var uluru = {lat: 24.7249979 , lng: 46.1630455 };
            // The map, centered at Uluru
            map = new google.maps.Map(document.getElementById('basic-map'), {
                zoom: 9,
                center: uluru
            });
            // The marker, positioned at Uluru
            marker = new google.maps.Marker({
                position: uluru,
                map: map,
                draggable:true,
            });

            google.maps.event.addListener(map, "click", function(event) {
                // get lat/lon of click
                var clickLat = event.latLng.lat();
                var clickLon = event.latLng.lng();

                // show in input box
                document.getElementById("lat").value = clickLat.toFixed(7);
                document.getElementById("lng").value = clickLon.toFixed(7);
                var latlng = new google.maps.LatLng(clickLat,clickLon);
                marker.setPosition(latlng);
                /*marker = new google.maps.Marker({
                      position: new google.maps.LatLng(clickLat,clickLon),
                      map: map
                   });*/
            });

            google.maps.event.addListener(marker, "dragend", function(event) {
                // get lat/lon of click
                var clickLat = event.latLng.lat();
                var clickLon = event.latLng.lng();

                // show in input box
                document.getElementById("lat").value = clickLat.toFixed(7);
                document.getElementById("lng").value = clickLon.toFixed(7);
                var latlng = new google.maps.LatLng(clickLat,clickLon);
                marker.setPosition(latlng);
                /*marker = new google.maps.Marker({
                      position: new google.maps.LatLng(clickLat,clickLon),
                      map: map
                   });*/
            });
        }
    </script>
@endpush
