<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>
    {{ filled($title ?? null) ? $title.' - '.config('app.name', 'Laravel') : config('app.name', 'Laravel') }}
</title>

<link rel="icon" href="/favicon.ico" sizes="any">
<link rel="icon" href="/favicon.svg" type="image/svg+xml">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">


<style>
        body { margin: 0; padding: 0; }
       
        #libremap { position: absolute; top: 0; bottom: 0; width: 100%; }



        .maplibregl-ctrl-basemaps {
                display: flex;
                flex-direction: row;
                pointer-events: auto;
                bottom: 15px;
                position: relative;
        }


        .maplibregl-ctrl-basemaps.reverse {
                flex-direction: row-reverse;
        }


        .maplibregl-ctrl-basemaps.column {
                flex-direction: column;
        }


        .maplibregl-ctrl-basemaps.column.reverse {
                flex-direction: column-reverse;
        }

        .maplibregl-ctrl-basemaps .basemap {
                width: 64px;
                height: 64px;
                margin: 2px;
                border: 2px solid #ccc;
                box-shadow: 0 1px 5px rgba(0, 0, 0, 0.65);
                cursor: pointer;
        }
        .maplibregl-ctrl-basemaps .basemap.active {
                border-color: orange;
                box-shadow: 2px 2px 4px #000;
        }


        .maplibregl-ctrl-basemaps.closed .basemap {
                 display: none;
        }



        .maplibregl-ctrl-basemaps.closed .basemap.active {
                display: block;
                border: 2px solid #ccc;
        }




</style>

 <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
     integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY="
     crossorigin=""/>

 <!-- Make sure you put this AFTER Leaflet's CSS -->
 <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
     integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo="
     crossorigin=""></script>


 <link rel="stylesheet"
    href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.css">

<link rel="stylesheet"
    href="https://unpkg.com/leaflet.markercluster/dist/MarkerCluster.Default.css">

<script src="https://unpkg.com/leaflet.markercluster/dist/leaflet.markercluster.js"></script>


<script src="https://cdn.jsdelivr.net/npm/maplibre-gl@4.7.0/dist/maplibre-gl.js"></script>
<link href="https://cdn.jsdelivr.net/npm/maplibre-gl@4.7.0/dist/maplibre-gl.css" rel="stylesheet" />



<script src="https://cdn.maptiler.com/maptiler-sdk-js/v4.0.2/maptiler-sdk.umd.min.js"></script>
<link href="https://cdn.maptiler.com/maptiler-sdk-js/v4.0.2/maptiler-sdk.css" rel="stylesheet" />


<link rel="stylesheet" href="https://unpkg.com/@maplibre/maplibre-gl-geocoder@1.5.0/dist/maplibre-gl-geocoder.css" />
<script src="https://unpkg.com/@maplibre/maplibre-gl-geocoder@1.5.0/dist/maplibre-gl-geocoder.min.js"></script>


@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance
