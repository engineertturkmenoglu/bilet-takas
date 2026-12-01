<x-app-layout>
    <x-slot name="title">İl Bazında Bilet Haritası - Yönetim</x-slot>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-2">
            <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-100 leading-tight">
                {{ __('İl Bazında Satıştaki Bilet Sayıları') }}
            </h2>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 px-3 py-2 bg-slate-700 hover:bg-primary-600 text-white text-sm font-medium rounded-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                Panele Dön
            </a>
        </div>
    </x-slot>

    <div class="py-6 sm:py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <p class="text-sm text-slate-600 dark:text-slate-400">
                Toplam <strong class="text-slate-900 dark:text-slate-100">{{ number_format($totalOnSale) }}</strong> bilet satışta.
            </p>

            <div class="bg-white dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 overflow-hidden">
                <div id="map" class="w-full" style="height: 620px;"></div>
            </div>

            <div class="flex flex-wrap gap-4 text-sm text-slate-600 dark:text-slate-400">
                <span>Renkler: açıktan koyuya = 0 → en yüksek il sayısı</span>
            </div>
        </div>
    </div>

    @push('styles')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
    <style>
        .map-bubble-wrap { background: none !important; border: none !important; display: flex !important; align-items: center !important; justify-content: center !important; cursor: pointer !important; }
        .leaflet-interactive { cursor: pointer; }
    </style>
    @endpush

    @push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
(function () {
    const cityCounts = @json($cityCounts);
    // GeoJSON bazen kısa isim kullanıyor (örn. Afyon)
    const geoNameToOur = { 'Afyon': 'Afyonkarahisar' };

    function getCount(geoName) {
        const ourName = geoNameToOur[geoName] || geoName;
        return Number(cityCounts[ourName]) || 0;
    }

    const maxCount = Math.max(1, ...Object.values(cityCounts).map(Number));
    const maxLog = Math.log(maxCount + 1);

    function getColor(count) {
        if (count === 0) return '#e2e8f0'; // slate-200
        const t = Math.log(count + 1) / maxLog;
        const r = Math.round(59 + (234 - 59) * t);
        const g = Math.round(130 + (179 - 130) * t);
        const b = Math.round(246 + (8 - 246) * t);
        return 'rgb(' + r + ',' + g + ',' + b + ')';
    }

    const map = L.map('map', { preferCanvas: true }).setView([39.0, 35.0], 6);
    L.tileLayer('https://{s}.basemaps.cartocdn.com/light_all/{z}/{x}/{y}{r}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> &copy; <a href="https://carto.com/attributions">CARTO</a>',
        subdomains: 'abcd',
        maxZoom: 20
    }).addTo(map);

    function getCentroid(coords) {
        // Polygon: coords = [ ring ]; MultiPolygon (first polygon): coords = [ ring1, ring2, ... ]
        var ring = coords[0];
        if (!ring || !ring.length) return [39, 35];
        var sumLat = 0, sumLng = 0, n = ring.length;
        for (var i = 0; i < n; i++) {
            sumLng += ring[i][0];
            sumLat += ring[i][1];
        }
        return [sumLat / n, sumLng / n];
    }

    var ticketsListUrl = '{{ route("admin.tickets.index") }}';
    function goToCityTickets(cityName) {
        window.location.href = ticketsListUrl + '?city=' + encodeURIComponent(cityName);
    }

    fetch('https://cdn.jsdelivr.net/gh/alpers/Turkey-Maps-GeoJSON@master/tr-cities.json')
        .then(function (res) { return res.json(); })
        .then(function (geojson) {
            var layerGroup = L.geoJSON(geojson, {
                style: function (feature) {
                    const count = getCount(feature.properties.name);
                    return {
                        fillColor: getColor(count),
                        weight: 1,
                        opacity: 1,
                        color: '#64748b',
                        fillOpacity: 0.85
                    };
                },
                onEachFeature: function (feature, layer) {
                    const count = getCount(feature.properties.name);
                    const name = feature.properties.name || 'Bilinmeyen';
                    var ourName = geoNameToOur[name] || name;
                    layer.on('click', function () { goToCityTickets(ourName); });
                    var coords = feature.geometry.type === 'MultiPolygon' ? feature.geometry.coordinates[0] : feature.geometry.coordinates;
                    var center = getCentroid(coords);
                    var bubbleHtml = '<div class="map-bubble" style="background:#fff;color:#1e293b;border:1px solid #94a3b8;border-radius:999px;min-width:26px;height:26px;line-height:24px;text-align:center;font-size:12px;font-weight:700;box-shadow:0 1px 3px rgba(0,0,0,0.15);white-space:nowrap;padding:0 8px;">' + count + '</div>';
                    var icon = L.divIcon({
                        html: bubbleHtml,
                        className: 'map-bubble-wrap',
                        iconSize: [48, 28],
                        iconAnchor: [24, 14]
                    });
                    var marker = L.marker(center, { icon: icon });
                    marker.on('click', function () { goToCityTickets(ourName); });
                    marker.bindTooltip(name + ': ' + count + ' — Tıklayın: biletleri listele', { permanent: false, direction: 'top', className: 'map-tooltip' });
                    marker.addTo(map);
                }
            });
            layerGroup.addTo(map);

            const grades = [0, 1, Math.max(2, Math.floor(maxCount / 4)), Math.max(3, Math.floor(maxCount / 2)), maxCount];
            const legend = L.control({ position: 'bottomright' });
            legend.onAdd = function () {
                const div = L.DomUtil.create('div', 'leaflet-legend');
                div.innerHTML = '<strong class="block mb-1 text-slate-700 dark:text-slate-300">Bilet sayısı</strong>';
                for (let i = 0; i < grades.length - 1; i++) {
                    div.innerHTML +=
                        '<span class="inline-block w-4 h-3 align-middle mr-1 border border-slate-400" style="background:' + getColor(grades[i]) + '"></span> ' +
                        grades[i] + (grades[i + 1] > grades[i] ? '–' + grades[i + 1] : '+') + '<br/>';
                }
                div.innerHTML += '<span class="inline-block w-4 h-3 align-middle mr-1 border border-slate-400" style="background:' + getColor(0) + '"></span> 0 (yok)<br/>';
                div.className += ' bg-white dark:bg-slate-800 px-2 py-2 rounded shadow text-xs text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-600';
                return div;
            };
            legend.addTo(map);
        })
        .catch(function (err) {
            console.error('GeoJSON yüklenemedi:', err);
            document.getElementById('map').innerHTML = '<div class="p-4 text-red-600 dark:text-red-400">Harita verisi yüklenemedi. Ağı kontrol edip tekrar deneyin.</div>';
        });
})();
    </script>
    @endpush
</x-app-layout>
