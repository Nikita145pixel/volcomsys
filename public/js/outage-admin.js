(() => {
  'use strict';
  const element = document.getElementById('outage-admin-map');
  if (!element || !window.L) {
    if (element) element.textContent = 'Карта не загрузилась. Координаты можно указать вручную.';
    return;
  }
  const latInput = document.getElementById('outage-lat');
  const lngInput = document.getElementById('outage-lng');
  const initial = [Number(latInput?.value || 53.5078), Number(lngInput?.value || 49.4204)];
  const map = L.map(element, { scrollWheelZoom: false }).setView(initial, 13);
  // Hide Leaflet's decorative flag/logo prefix; keep OpenStreetMap attribution.
  if (map.attributionControl) map.attributionControl.setPrefix(false);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
  }).addTo(map);
  const marker = L.marker(initial, { draggable: true }).addTo(map);
  const updateInputs = (point) => {
    if (latInput) latInput.value = point.lat.toFixed(6);
    if (lngInput) lngInput.value = point.lng.toFixed(6);
  };
  const updateMarker = () => {
    const point = [Number(latInput?.value), Number(lngInput?.value)];
    if (point.every(Number.isFinite)) marker.setLatLng(point);
  };
  map.on('click', event => { marker.setLatLng(event.latlng); updateInputs(event.latlng); });
  marker.on('dragend', () => updateInputs(marker.getLatLng()));
  latInput?.addEventListener('change', updateMarker);
  lngInput?.addEventListener('change', updateMarker);
})();
