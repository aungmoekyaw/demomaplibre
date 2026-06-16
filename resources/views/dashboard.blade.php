<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">


        <!-- Modal Background -->
        <div id="modalOverlay"
            class="fixed inset-0 bg-black/50 hidden items-center justify-center z-9999">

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

        <div>

            <button class="px-3 py-1 bg-blue-500 text-white rounded" onclick="renderByType('all')">All</button>

            @foreach($businessTypes as $type)
                <button class="px-3 py-1 bg-blue-500 text-white rounded" onclick="renderByType({{ $type->id }})">
                    {{ $type->name }}
                </button>
            @endforeach

        </div>

        <div class="relative h-full flex-1 overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">
            
            
            
            <div id="map" class="h-full w-full"></div>

            <script>

                 const businesses = @json($businesses);
                 const types = @json($businessTypes);

                
                 console.log(businesses);
                 


                 function openModal() {
                        document.getElementById('modalOverlay').classList.remove('hidden');
                        document.getElementById('modalOverlay').classList.add('flex');
                    }

                    // Modal Close
                 function closeModal() {
                        document.getElementById('modalOverlay').classList.add('hidden');
                        document.getElementById('modalOverlay').classList.remove('flex');

                         window.location.href = "{{ route('dashboard') }}";
                    }



                


                const map = L.map('map').setView([16.84499149849897, 96.17125725086828], 10);

                const tiles = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; <a href="http://www.openstreetmap.org/copyright">OpenStreetMap</a>'
                }).addTo(map);

                var markers = L.markerClusterGroup();


                var bounds = [[16.86401861495242, 96.13351241063398], [16.846188768633017, 96.13691622772984]]; 

                // Rectangle ကို ဖန်တီးပြီး မြေပုံပေါ်ထည့်ပါ
                L.rectangle(bounds, {color: "#ff7800", weight: 1, fillOpacity: 0.5})
                    .bindPopup("ဒါကတော့ စတုဂံဧရိယာပါ။")
                    .addTo(map);
                                

                
                /*
                businesses.forEach(b => {

                    let marker = L.marker([
                            b.lat,
                            b.lng
                        ]);

                        marker.bindPopup(`
                        <div style="width:200px">
                            <img 
                                src="/storage/${b.images}" 
                                alt="${b.name}"
                                style="width:100%; height:120px; object-fit:cover; border-radius:8px;"
                            >

                            <h4 style="margin-top:10px;">
                                ${b.name}
                            </h4>

                            <p>
                                ${b.lat} ${b.lng}
                            </p>
                        </div>
                    `);

                        markers.addLayer(marker);
                });

                map.addLayer(markers);  */

                

                function renderByType(typeId = 'all') {

                   markers.clearLayers();

                   businesses.forEach(b => {

                        if (typeId !== 'all' && b.business_types_id != typeId) {
                            return;
                        }

                        let marker = L.marker([
                            parseFloat(b.lat),
                            parseFloat(b.lng)
                        ]);

                            marker.bindPopup(`
                            <div style="width:200px">
                                <img 
                                    src="/storage/${b.images}" 
                                    alt="${b.name}"
                                    style="width:100%; height:120px; object-fit:cover; border-radius:8px;"
                                >

                                <h4 style="margin-top:10px;">
                                    ${b.name}
                                </h4>

                                <p>
                                    ${b.lat} ${b.lng}
                                </p>
                            </div>
                        `);

                        
                        markers.addLayer(marker);
                        map.addLayer(markers);
                       
                        /*
                        
                        L.marker([b.lat, b.lng])
                        .bindPopup(`
                            <div>
                                <img src="/storage/${b.images}" width="100%">
                                <h4>${b.name}</h4>
                            </div>
                        `)
                        .addTo(markerLayer); */


                        

                    });

                    

                }

                
               

                var marker;

                function onMapClick(e) {

                    // coordinate input ထဲထည့်မယ်
                    //document.getElementById('coordinates').value =
                        //e.latlng.lat + ',' + e.latlng.lng;

                     const lat = e.latlng.lat;
                     const lng = e.latlng.lng;

                     // Set Coordinates
                     document.getElementById('coordinates').value = lat + ',' + lng;

                     // Set Individual Values
                     document.getElementById('lat').value = lat;
                     document.getElementById('lng').value = lng;
                    
                  

                    if (marker) {
                        marker.setLatLng(e.latlng);
                    } else {
                        marker = L.marker(e.latlng).addTo(map);
                    }

                    openModal();
                }

                map.on('click', onMapClick);


                const markerLayer = L.layerGroup().addTo(map);


                renderByType('all');
            

            </script>
        </div>
    </div>
</x-layouts::app>
