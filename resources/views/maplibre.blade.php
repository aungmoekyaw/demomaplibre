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




        <!-- Modal Background Overlay -->
        <div id="drawingModal" class="modal-overlay" style="display: none;">
            <div class="modal-content">
                <div class="modal-header">
                    <h3>✏️ Save Drawing</h3>
                    <button class="modal-close" onclick="closeModal()">&times;</button>
                </div>
                
                <div class="modal-body">
                    <!-- Dataset Name Input -->
                    <div class="form-group">
                        <label for="datasetName">Dataset Name <span class="required">*</span></label>
                        <input type="text" id="datasetName" class="form-control" placeholder="Enter dataset name..." required>
                    </div>

                    <!-- Geometry Type Input -->
                    <div class="form-group">
                        <label for="geometryType">Geometry Type <span class="required">*</span></label>
                        <select id="geometryType" class="form-control" required>
                            <option value="">Select type...</option>
                            <option value="Polygon">Polygon</option>
                            <option value="LineString">LineString</option>
                            <option value="Point">Point</option>
                            <option value="MultiPolygon">MultiPolygon</option>
                        </select>
                    </div>

                    <!-- GeoJSON Preview -->
                    <div class="form-group">
                        <label>GeoJSON Data</label>
                        <div class="geojson-preview" id="geojsonPreview">
                            <pre><code id="geojsonCode">No data yet...</code></pre>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" onclick="closeModal()">Cancel</button>
                    <button class="btn btn-primary" id="submitBtn" onclick="submitDrawing()">
                        <span id="submitText">💾 Save to Database</span>
                        <span id="submitSpinner" style="display: none;">⏳ Saving...</span>
                    </button>
                </div>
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
                let currentmakerstate ='false';
                const allLocations = @json($businesses);
                let currentGeoJSON = null;
                let currentDrawingData = null;





              

               



               

                class ToggleSwitchControl {
                        constructor() {
                            this._container = null;
                        }

                        onAdd(map) {
                            this._container = document.createElement('div');
                            this._container.className = 'maplibregl-ctrl maplibregl-ctrl-group';
                            this._container.style.cssText = 'padding: 5px 12px; background: white; border-radius: 4px; box-shadow: 0 0 0 2px rgba(0,0,0,0.1);';

                           
                            const wrapper = document.createElement('div');
                            wrapper.style.cssText = 'display: flex; align-items: center; gap: 10px; font-family: Arial, sans-serif; font-size: 13px;';

                            
                            const textLabel = document.createElement('span');
                            textLabel.textContent = '📍 Marker On/Off';
                            textLabel.style.cssText = 'color: #333; font-weight: 500; user-select: none; white-space: nowrap;';

                            
                            const switchLabel = document.createElement('label');
                            switchLabel.className = 'switch';
                            switchLabel.style.cssText = 'display: flex; align-items: center; cursor: pointer; margin: 0;';

                            const input = document.createElement('input');
                            input.type = 'checkbox';
                            input.checked = false;

                            const span = document.createElement('span');
                            span.className = 'slider round';
                            span.style.cssText = 'position: relative; display: inline-block; width: 40px; height: 24px; background-color: #ccc; border-radius: 24px; transition: .4s; flex-shrink: 0;';

                            const sliderThumb = document.createElement('span');
                            sliderThumb.style.cssText = 'position: absolute; content: ""; height: 18px; width: 18px; left: 3px; bottom: 3px; background-color: white; border-radius: 50%; transition: .4s;';
                            span.appendChild(sliderThumb);

                            switchLabel.appendChild(input);
                            

                            
                            wrapper.appendChild(textLabel);
                            wrapper.appendChild(switchLabel);

                           
                            this._container.appendChild(wrapper);

                            
                            input.addEventListener('change', (e) => {
                                const isChecked = e.target.checked;

                                if (isChecked) {
                                    span.style.backgroundColor = '#4CAF50';
                                    sliderThumb.style.transform = 'translateX(16px)';
                                } else {
                                    span.style.backgroundColor = '#ccc';
                                    sliderThumb.style.transform = 'translateX(0px)';
                                }

                                console.log('Toggle state changed to:', isChecked);
                                if (isChecked) {
                                    currentmakerstate = true;
                                } else {
                                    currentmakerstate = false;
                                }
                            });

                            return this._container;
                        }

                        onRemove() {
                            if (this._container.parentNode) {
                                this._container.parentNode.removeChild(this._container);
                            }
                            this._container = null;
                        }
                }

               


                 
             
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


                    const draw = new MaplibreTerradrawControl.MaplibreTerradrawControl({
                            modes: [
                                // 'render', comment this to always show drawing tool
                                'point',
                                'linestring',
                                'polygon',
                                'rectangle',
                                'circle',
                                'freehand',
                                'angled-rectangle',
                                'sensor',
                                'sector',
                                'select',
                                'delete-selection',
                                'delete',
                                'download'
                            ],
                            open: true,
                    });


                     
                draw.on('drawend', (event) => {
                   
                    currentDrawingData = event.data;
                    currentGeoJSON = event.data.geometry;
                    
                   
                    openModal(event.data);
                });

                
                function openModal(geojsonData) {
                    const modal = document.getElementById('drawingModal');
                    const geojsonCode = document.getElementById('geojsonCode');
                    
                    
                    geojsonCode.textContent = JSON.stringify(geojsonData, null, 2);
                    
                   
                    document.getElementById('datasetName').value = '';
                    document.getElementById('geometryType').value = '';
                    
                   
                    if (geojsonData.geometry) {
                        const type = geojsonData.geometry.type;
                        const typeSelect = document.getElementById('geometryType');
                        for (let option of typeSelect.options) {
                            if (option.value === type) {
                                typeSelect.value = type;
                                break;
                            }
                        }
                    }
                    
                    modal.style.display = 'flex';
                }

                
                function closeModal() {
                    document.getElementById('drawingModal').style.display = 'none';
                    currentGeoJSON = null;
                    currentDrawingData = null;
                }

               
                async function submitDrawing() {
                    const datasetName = document.getElementById('datasetName').value.trim();
                    const geometryType = document.getElementById('geometryType').value;
                    const submitBtn = document.getElementById('submitBtn');
                    const submitText = document.getElementById('submitText');
                    const submitSpinner = document.getElementById('submitSpinner');
                    
                   
                    if (!datasetName) {
                        alert('Please enter a dataset name.');
                        document.getElementById('datasetName').focus();
                        return;
                    }
                    
                    if (!geometryType) {
                        alert('Please select a geometry type.');
                        document.getElementById('geometryType').focus();
                        return;
                    }
                    
                    if (!currentGeoJSON) {
                        alert('No drawing data found. Please draw something first.');
                        return;
                    }
                    
                    
                    submitBtn.disabled = true;
                    submitText.style.display = 'none';
                    submitSpinner.style.display = 'inline';
                    
                    try {
                       
                        const payload = {
                            dataset_name: datasetName,
                            geometry_type: geometryType,
                            geojson: currentDrawingData 
                        };
                        
                       
                        const response = await fetch('/api/save-drawing', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
                                'Accept': 'application/json'
                            },
                            body: JSON.stringify(payload)
                        });
                        
                        const result = await response.json();
                        
                        if (response.ok) {
                           
                            alert('✅ Drawing saved successfully!');
                            console.log('Saved:', result);
                            closeModal();
                            
                           
                        } else {
                           
                            alert('❌ Error: ' + (result.message || 'Failed to save drawing'));
                            console.error('Server error:', result);
                        }
                        
                    } catch (error) {
                        console.error('Network error:', error);
                        alert('❌ Network error. Please check your connection and try again.');
                    } finally {
                       
                        submitBtn.disabled = false;
                        submitText.style.display = 'inline';
                        submitSpinner.style.display = 'none';
                    }
                }

                
                document.addEventListener('click', (event) => {
                    const modal = document.getElementById('drawingModal');
                    if (event.target === modal) {
                        closeModal();
                    }
                });

                
                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') {
                        closeModal();
                    }
                });
                    
                    map.addControl(draw, 'top-right');
      


               


                    map.on('click', (e) => {
                                const { lng, lat } = e.lngLat;
                                
                                
                                const features = map.queryRenderedFeatures(e.point, {
                                    layers: ['unclustered-point', 'clusters','newdataset-layer','outline-layer'] // စစ်ဆေးမယ့် layer တွေ
                                });
                                
                               
                                if (features.length > 0) {
                                    console.log('Location already exists here');
                                    return;
                                }


                                if(currentmakerstate == true){

                                   
                                    openModal(lat, lng);

                                }
                                
                               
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

                   
                   const toggleControl = new ToggleSwitchControl();
                   map.addControl(toggleControl, 'top-right');
                   
               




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
                
               
                function closeModal() {
                    document.getElementById('modalOverlay').classList.add('hidden');
                }
                
               function openModal(lat = '', lng = '') {
                    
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