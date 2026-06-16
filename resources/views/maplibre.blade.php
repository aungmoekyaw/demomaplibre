<x-layouts::app :title="__('MapLibre')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">

        <!-- Modal Background -->
        <div id="modalOverlay"
            class="fixed inset-0 bg-black/50 hidden flex items-center justify-center z-9999">
        
      

            <!-- Modal Box -->
            <div class="bg-white w-full max-w-md rounded-xl shadow-lg p-6">

                <div class="flex justify-between items-center mb-4">
                    <h2 class="text-xl font-bold">Add Location</h2>

                    <button onclick="closeModal()"
                        class="text-gray-500 hover:text-red-500 text-2xl">
                        &times;
                    </button>
                </div>

                <form action="{{ route('business-details.store') }}" method="POST" enctype="multipart/form-data">

                    @csrf
                    <!-- Name -->
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Name</label>

                        <input type="text"
                            name="name"
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <!-- Image -->
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Image</label>

                        <input type="file"
                            name="image"
                            class="w-full border rounded-lg px-3 py-2">
                    </div>

                    <!-- Coordinates -->
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Coordinates</label>

                        <input type="text"
                            id="coordinates"
                            name="coordinates"
                            readonly
                            class="w-full border rounded-lg px-3 py-2 bg-gray-100">
                    </div>

                    <!-- Latitude -->
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Latitude</label>

                        <input type="text"
                            id="lat"
                            name="lat"
                            readonly
                            class="w-full border rounded-lg px-3 py-2 bg-gray-100">
                    </div>

                    <!-- Longitude -->
                    <div class="mb-4">
                        <label class="block mb-1 font-medium">Longitude</label>

                        <input type="text"
                            id="lng"
                            name="lng"
                            readonly
                            class="w-full border rounded-lg px-3 py-2 bg-gray-100">
                    </div>

                     <!-- BUSINESS TYPE -->
                    <div class="mb-4">

                        <label>Business Type</label>

                        <select
                            wire:model="business_type_id"
                            name="business_type_id"
                            class="w-full border rounded-lg px-3 py-2">

                            <option value="">
                                Select Type
                            </option>

                            @foreach($businessTypes as $type)

                                <option value="{{ $type->id }}">
                                    {{ $type->name }}
                                </option>

                            @endforeach

                        </select>
                    </div>

                    <!-- Submit -->
                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-lg">
                        Submit
                    </button>

                </form>
            </div>
        </div> 


        @if(session('success'))
            <div class="bg-green-500 text-white p-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

      

        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
            
            <div id="libremap" class="h-full w-full"></div>


        

        <script>
                let map;
                let currentFilter = 'all';
                

               
               
                const allLocations = @json($businesses);


                 
             
                function convertToGeoJSON(locations) {
                    return {
                        type: 'FeatureCollection',
                        features: locations.map(location => ({
                            type: 'Feature',
                            geometry: {
                                type: 'Point',
                                coordinates: [parseFloat(location.lng), parseFloat(location.lat)]
                            },
                            properties: {
                                id: location.id,
                                name: location.name,
                                lat: location.lat,
                                lng: location.lng,
                                images: location.images,
                                business_type_id: location.business_type_id,
                                description: location.description || ''
                            }
                        }))
                    };
                }


                function filterDataByType(typeId) {

                    console.log('Filtering by type:', typeId);

                    if (typeId === 'all') {
                        return allLocations;
                    }
                    return allLocations.filter(location => location.business_type_id == typeId);
                    
                }
                
                
                
               
                function renderByType(typeId) {
                    currentFilter = typeId;

                    
                    const filteredLocations = filterDataByType(typeId);
                    const geoJsonData = convertToGeoJSON(filteredLocations);
                    



                     map.addSource('newdataset', {
                            type: 'geojson',
                            data: 'https://api.maptiler.com/data/019ed1cc-bbb2-72d5-877f-715dfc1199be/features.json?key=0XaNidaouooAIFahuHOb'
                        });

                        map.addLayer({
                            id: 'newdataset-layer',
                            type: 'fill',
                            source: 'newdataset',
                            paint: {
                                'fill-color': '#98b',
                                'fill-opacity': 0.8   
                            }
                        });

                        map.addLayer({
                            id: 'outline-layer',
                            type: 'line',
                            source: 'newdataset',
                            paint: {
                                'line-color': '#ff6b6b',
                                'line-width': 3
                            }
                        });

                    map.on('click', 'newdataset-layer', (e) => {

                       
                       new maplibregl.Popup()
                            .setLngLat(e.lngLat)
                            .setHTML(`<div style="padding:5px; font-size:14px; font-weight:bold;">${e.features[0].properties.Name}</div>`)
                            .addTo(map);
                    });

                    
                    
                    
                    if (map.getSource('businesses')) {
                        map.getSource('businesses').setData(geoJsonData);
                    } else {
                        
                        map.addSource('businesses', {
                            type: 'geojson',
                            data: geoJsonData,
                            cluster: true,
                            clusterMaxZoom: 14,     
                            clusterRadius: 60       
                        });
                        
                        
                        map.addLayer({
                            id: 'clusters',
                            type: 'circle',
                            source: 'businesses',
                            filter: ['has', 'point_count'],
                            paint: {
                                'circle-color': [
                                    'step',
                                    ['get', 'point_count'],
                                    '#51bbd6',  // 10 အောက်
                                    10, '#f1f075',  // 10-99
                                    100, '#f28cb1'  // 100 အထက်
                                ],
                                'circle-radius': [
                                    'step',
                                    ['get', 'point_count'],
                                    20,   // 10 အောက်
                                    30,   // 10-99
                                    40    // 100 အထက်
                                ],
                                'circle-stroke-width': 2,
                                'circle-stroke-color': '#ffffff'
                            }
                        });
                        
                       
                        map.addLayer({
                            id: 'cluster-count',
                            type: 'symbol',
                            source: 'businesses',
                            filter: ['has', 'point_count'],
                            layout: {
                                'text-field': '{point_count}',
                                'text-size': 14,
                                'text-font': ['Open Sans Bold', 'Arial Unicode MS Bold']
                            },
                            paint: {
                                'text-color': '#ffffff'
                            }
                        });
                        
                        
                        map.addLayer({
                            id: 'unclustered-point',
                            type: 'circle',
                            source: 'businesses',
                            filter: ['!', ['has', 'point_count']],
                            paint: {
                                'circle-color': '#4264fb',
                                'circle-radius': 8,
                                'circle-stroke-width': 2,
                                'circle-stroke-color': '#ffffff'
                            }
                        });
                        
                       
                        map.on('click', 'clusters', (e) => {
                            const features = map.queryRenderedFeatures(e.point, {
                                layers: ['clusters']
                            });
                            const clusterId = features[0].properties.cluster_id;
                            const source = map.getSource('businesses');
                            
                            source.getClusterExpansionZoom(clusterId, (err, zoom) => {
                                if (err) return;
                                
                                map.easeTo({
                                    center: features[0].geometry.coordinates,
                                    zoom: zoom
                                });
                            });
                        });
                        
                       
                        map.on('click', 'unclustered-point', (e) => {
                            const coordinates = e.features[0].geometry.coordinates.slice();
                            const props = e.features[0].properties;
                            
                            // Popup HTML
                            const popupHTML = `
                                <div style="width:200px">
                                    <img 
                                        src="/storage/${props.images}" 
                                        alt="${props.name}"
                                        style="width:100%; height:120px; object-fit:cover; border-radius:8px;"
                                        onerror="this.src='/storage/default-image.jpg'"
                                    >
                                    <h4 style="margin-top:10px; margin-bottom:5px; font-size:16px; font-weight:bold;">
                                        ${props.name}
                                    </h4>
                                    <p style="margin:5px 0; color:#666; font-size:12px;">
                                        📍 ${props.lat}, ${props.lng}
                                    </p>
                                    ${props.description ? `<p style="font-size:12px;">${props.description}</p>` : ''}
                                </div>
                            `;
                            
                            new maplibregl.Popup()
                                .setLngLat(coordinates)
                                .setHTML(popupHTML)
                                .addTo(map);
                        });
                        
                   
                        map.on('mouseenter', 'clusters', () => {
                            map.getCanvas().style.cursor = 'pointer';
                        });
                        
                        map.on('mouseleave', 'clusters', () => {
                            map.getCanvas().style.cursor = '';
                        });
                        
                        map.on('mouseenter', 'unclustered-point', () => {
                            map.getCanvas().style.cursor = 'pointer';
                        });
                        
                        map.on('mouseleave', 'unclustered-point', () => {
                            map.getCanvas().style.cursor = '';
                        });


                        map.on('mouseenter', 'newdataset-layer', () => {
                            map.getCanvas().style.cursor = 'pointer';
                        });
                        
                        map.on('mouseleave', 'newdataset-layer', () => {
                            map.getCanvas().style.cursor = '';
                        });
                    }
                }
            
                
                // Map initialize 
                document.addEventListener('DOMContentLoaded', function() {

                    const key = '0XaNidaouooAIFahuHOb'; // MapTiler API key

                    const baseMaps = {
                            "streets-v4": {
                                img: `https://cloud.maptiler.com/static/img/maps/streets-v4.png`
                            },

                            "hybrid-v4": {
                                img: `https://cloud.maptiler.com/static/img/maps/hybrid-v4.png`
                            },

                            "openstreetmap": {
                                img: `https://cloud.maptiler.com/static/img/maps/openstreetmap.png`
                            }
                    }

                    const initialStyle = Object.keys(baseMaps)[0]; // ပထမဆုံး basemap ကို default အဖြစ် သတ်မှတ်ခြင်း

                    map = new maplibregl.Map({
                        container: 'libremap',
                        style: `https://api.maptiler.com/maps/${initialStyle}/style.json?key=${key}`,
                        center: [96.195132, 16.866069],
                        zoom: 12
                    });
                    
                    map.addControl(new maplibregl.NavigationControl(), 'top-right');
      


                    map.on('click', (e) => {
                                const { lng, lat } = e.lngLat;
                                
                                // နှိပ်လိုက်တဲ့နေရာမှာ ရှိပြီးသား marker ရှိမရှိ စစ်ဆေးပါ
                                const features = map.queryRenderedFeatures(e.point, {
                                    layers: ['unclustered-point', 'clusters','newdataset-layer','outline-layer'] // စစ်ဆေးမယ့် layer တွေ
                                });
                                
                                // marker ရှိပြီးသားဆိုရင် modal မဖွင့်ပါနဲ့
                                if (features.length > 0) {
                                    console.log('Location already exists here');
                                    return;
                                }
                                
                                // marker မရှိမှသာ modal ဖွင့်ပါ
                                openModal(lat, lng);
                            });
                    

                    class layerSwitcherControl {

                                constructor(options) {

                                    this._options = {...options};
                                    this._container = document.createElement("div");
                                    const styleClasses = this._container.classList

                                    styleClasses.add("maplibregl-ctrl","maplibregl-ctrl-basemaps","closed");
                                   

                                    this._container.addEventListener("mouseenter", () => {
                                        styleClasses.remove("closed");
                                    });

                                    this._container.addEventListener("mouseleave", () => {
                                        styleClasses.add("closed");
                                    });
                                }

                                onAdd(map) {
                                    this._map = map;
                                    const basemapsList = this._options.basemaps;

                                    Object.keys(basemapsList).forEach((mapId) => {

                                       

                                        const basemapContainer = document.createElement("img");
                                        const atributes = basemapsList[mapId];

                                       
                                        basemapContainer.src = atributes.img;

                                        basemapContainer.classList.add("basemap");
                                        basemapContainer.dataset.id = mapId;
                                        

                                        basemapContainer.addEventListener("click", () =>{
                                            const activeElement = this._container.querySelector(".active");
                                            activeElement.classList.remove("active");
                                            basemapContainer.classList.add("active");

                                            let styleUrl = `https://api.maptiler.com/maps/${mapId}/style.json?key=${key}`;
                                            map.setStyle(styleUrl, {diff: true});

                                            map.once('styledata', () => {
                                                renderByType(currentFilter);
                                            });

                                            
                                        });


                                        this._container.appendChild(basemapContainer);

                                        if(this._options.initialBasemap === mapId){
                                            basemapContainer.classList.add("active");
                                        }
                                    });

                                    return this._container;
                                
                                }

                                onRemove(){
                                    this._container.parentNode.removeChild(this._container);
                                    delete this._map;
                                }
                    }


                    

                   map.addControl(new layerSwitcherControl({basemaps: baseMaps, initialBasemap: initialStyle}), 'bottom-left');

                   
                /*
                    
                    map.on('load', () => {
                        renderByType('all');
                    }); */




                    map.on('load', async () => {
                         
                        renderByType('all');

                        
                        
                        // Geocoder service
                        const geocoderService = {
                            forwardGeocode: async (config) => {
                                const url = `https://nominatim.openstreetmap.org/search?q=${encodeURIComponent(config.query)}&format=json&limit=5`;
                                const response = await fetch(url);
                                const data = await response.json();
                                return {
                                    features: data.map(item => ({
                                        geometry: { coordinates: [parseFloat(item.lon), parseFloat(item.lat)] },
                                        place_name: item.display_name,
                                        center: [parseFloat(item.lon), parseFloat(item.lat)]
                                    }))
                                };
                            }
                        };
                        
                        const geocoder = new MaplibreGeocoder(geocoderService, {
                            maplibregl: maplibregl,
                            placeholder: 'Search location...',
                            marker: true,
                            flyTo: { duration: 1000, zoom: 15 }
                        });
                        
                        map.addControl(geocoder, 'top-left');
                    });
                });
                
                // Modal functions 
                function closeModal() {
                    document.getElementById('modalOverlay').classList.add('hidden');
                }
                
               function openModal(lat = '', lng = '') {
                    // နေရာအသစ်အတွက်မှသာ modal ဖွင့်မယ်
                    if (!lat || !lng) {
                        console.log('Please click on empty area to add new location');
                        return;
                    }
                    
                    document.getElementById('coordinates').value = `${lat}, ${lng}`;
                    document.getElementById('lat').value = lat;
                    document.getElementById('lng').value = lng;
                    document.getElementById('modalOverlay').classList.remove('hidden');
             }
                                
               
               
        </script>
        </div>
    </div>
</x-layouts::app>