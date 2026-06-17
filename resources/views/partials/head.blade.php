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



        /* Modal Overlay */
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    z-index: 9999;
    display: flex;
    justify-content: center;
    align-items: center;
    animation: fadeIn 0.3s ease;
}

/* Modal Content */
.modal-content {
    background: white;
    border-radius: 12px;
    max-width: 600px;
    width: 90%;
    max-height: 90vh;
    overflow-y: auto;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    animation: slideUp 0.3s ease;
}

        /* Modal Header */
        .modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid #e5e7eb;
        display: flex;
        justify-content: space-between;
        align-items: center;
        }

        .modal-header h3 {
        margin: 0;
        font-size: 20px;
        color: #1f2937;
        }

        .modal-close {
        background: none;
        border: none;
        font-size: 28px;
        cursor: pointer;
        color: #9ca3af;
        transition: color 0.2s;
        }

        .modal-close:hover {
        color: #ef4444;
        }

        /* Modal Body */
        .modal-body {
        padding: 24px;
        }

        /* Form Group */
        .form-group {
        margin-bottom: 20px;
        }

        .form-group label {
        display: block;
        font-weight: 600;
        color: #374151;
        margin-bottom: 6px;
        font-size: 14px;
        }

        .form-group .required {
        color: #ef4444;
        margin-left: 2px;
        }

        .form-control {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d1d5db;
        border-radius: 6px;
        font-size: 14px;
        transition: border-color 0.2s;
        box-sizing: border-box;
        }

        .form-control:focus {
        outline: none;
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        /* GeoJSON Preview */
        .geojson-preview {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        padding: 12px;
        max-height: 200px;
        overflow: auto;
        }

        .geojson-preview pre {
        margin: 0;
        font-family: 'Courier New', monospace;
        font-size: 12px;
        color: #1f2937;
        white-space: pre-wrap;
        word-wrap: break-word;
        }

        /* Modal Footer */
        .modal-footer {
        padding: 16px 24px;
        border-top: 1px solid #e5e7eb;
        display: flex;
        justify-content: flex-end;
        gap: 10px;
        }

        /* Buttons */
        .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 6px;
        font-weight: 600;
        font-size: 14px;
        cursor: pointer;
        transition: all 0.2s;
        }

        .btn-secondary {
        background: #e5e7eb;
        color: #374151;
        }

        .btn-secondary:hover {
        background: #d1d5db;
        }

        .btn-primary {
        background: #3b82f6;
        color: white;
        }

        .btn-primary:hover {
        background: #2563eb;
        }

        .btn-primary:disabled {
        opacity: 0.6;
        cursor: not-allowed;
        }

        /* Animations */
        @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
        }

        @keyframes slideUp {
        from { transform: translateY(20px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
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



<script src="https://cdn.jsdelivr.net/npm/@watergis/maplibre-gl-terradraw@1.0.1/dist/maplibre-gl-terradraw.umd.js"></script>
<link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/@watergis/maplibre-gl-terradraw@1.0.1/dist/maplibre-gl-terradraw.css"
/>


@fonts

@vite(['resources/css/app.css', 'resources/js/app.js'])
@fluxAppearance
