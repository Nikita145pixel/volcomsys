(() => {
  'use strict';

  const formatMoney = value => new Intl.NumberFormat('ru-RU', {
    style: 'currency', currency: 'RUB', minimumFractionDigits: 2, maximumFractionDigits: 2
  }).format(Number.isFinite(value) ? value : 0);

  function initCalculator() {
    const root = document.querySelector('[data-tariff-calculator]');
    if (!root) return;
    const waterRate = Number(root.dataset.waterRate);
    const sewerRate = Number(root.dataset.sewerRate);
    const waterInput = root.querySelector('[data-calc-water]');
    const sewerInput = root.querySelector('[data-calc-sewer]');
    const waterOutput = root.querySelector('[data-calc-water-result]');
    const sewerOutput = root.querySelector('[data-calc-sewer-result]');
    const totalOutput = root.querySelector('[data-calc-total]');
    if (![waterRate, sewerRate].every(Number.isFinite) || !waterInput || !sewerInput) return;

    const readVolume = input => {
      const value = Number(String(input.value).replace(',', '.'));
      if (!Number.isFinite(value) || value < 0) return 0;
      return Math.min(value, 100000);
    };
    const calculate = () => {
      const water = readVolume(waterInput) * waterRate;
      const sewer = readVolume(sewerInput) * sewerRate;
      if (waterOutput) waterOutput.textContent = formatMoney(water);
      if (sewerOutput) sewerOutput.textContent = formatMoney(sewer);
      if (totalOutput) totalOutput.textContent = formatMoney(water + sewer);
    };
    [waterInput, sewerInput].forEach(input => input.addEventListener('input', calculate));
    calculate();
  }

  const escapeHtml = value => String(value ?? '').replace(/[&<>"']/g, char => ({
    '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
  }[char]));
  const statusLabels = { active: 'Идут работы', planned: 'Запланировано', completed: 'Завершено' };
  const typeLabels = { water: 'Холодное водоснабжение', sewer: 'Водоотведение' };
  const dateLabel = value => {
    if (!value) return 'Время уточняется';
    const date = new Date(value);
    if (Number.isNaN(date.getTime())) return value;
    return new Intl.DateTimeFormat('ru-RU', { day: '2-digit', month: '2-digit', year: 'numeric', hour: '2-digit', minute: '2-digit' }).format(date);
  };

  function initOutageMap() {
    const mapElement = document.getElementById('outage-map');
    if (!mapElement) return;
    const listElement = document.getElementById('outage-list');
    const countElement = document.getElementById('outage-count');
    const updatedElement = document.getElementById('outage-updated');
    const searchInput = document.getElementById('outage-search');
    const districtSelect = document.getElementById('outage-district');
    const statusSelect = document.getElementById('outage-status');
    let records = [];
    let markers = new Map();
    let map = null;
    let feedError = false;

    if (window.L) {
      map = L.map(mapElement, { scrollWheelZoom: false }).setView([53.5078, 49.4204], 12);
      // Hide Leaflet's decorative flag/logo prefix; keep OpenStreetMap copyright attribution.
      if (map.attributionControl) map.attributionControl.setPrefix(false);
      const tileLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
      }).addTo(map);
      let tileWarningShown = false;
      tileLayer.on('tileerror', () => {
        if (tileWarningShown) return;
        tileWarningShown = true;
        const warning = document.createElement('div');
        warning.className = 'map-network-warning';
        warning.setAttribute('role', 'status');
        warning.innerHTML = 'Не удалось загрузить подложку карты. Проверьте подключение к интернету. <a href="https://www.openstreetmap.org/" target="_blank" rel="noopener">Открыть карту отдельно ↗</a>';
        mapElement.appendChild(warning);
      });
    } else {
      mapElement.innerHTML = '<div class="map-fallback"><strong>Интерактивная карта временно недоступна</strong><p>Проверьте подключение к интернету или откройте официальные уведомления РКС.</p><a href="https://volcomsys.ru/dish" target="_blank" rel="noopener">Открыть уведомления РКС ↗</a></div>';
    }

    const getFiltered = () => {
      const query = (searchInput?.value || '').trim().toLocaleLowerCase('ru');
      const district = districtSelect?.value || '';
      const status = statusSelect?.value || 'active';
      return records.filter(item => {
        const matchesQuery = !query || `${item.address} ${item.title} ${item.description}`.toLocaleLowerCase('ru').includes(query);
        const matchesDistrict = !district || item.district === district;
        const matchesStatus = status === 'all' || item.status === status;
        return matchesQuery && matchesDistrict && matchesStatus;
      });
    };

    const renderList = filtered => {
      if (!listElement) return;
      if (countElement) countElement.textContent = String(filtered.length);
      if (!filtered.length) {
        const hasAny = records.length > 0;
        if (feedError) {
          listElement.innerHTML = '<div class="outage-empty"><span class="outage-empty-mark">!</span><strong>Не удалось загрузить данные</strong><p>Проверьте подключение и повторите попытку. Актуальные официальные сообщения доступны на сайте РКС.</p><a href="https://volcomsys.ru/dish" target="_blank" rel="noopener">Открыть официальные отключения ↗</a></div>';
        } else {
          listElement.innerHTML = `<div class="outage-empty"><span class="outage-empty-mark">${hasAny ? '⌕' : '✓'}</span><strong>${hasAny ? 'По фильтру ничего не найдено' : 'Нет опубликованных записей'}</strong><p>${hasAny ? 'Попробуйте изменить район, статус или запрос.' : 'В локальном реестре пока нет подтверждённых записей. Сверяйте актуальную информацию с официальными публикациями РКС.'}</p><a href="https://volcomsys.ru/dish" target="_blank" rel="noopener">Открыть официальные отключения ↗</a></div>`;
        }
        return;
      }
      listElement.innerHTML = filtered.map(item => `<button class="outage-list-item" type="button" data-outage-id="${escapeHtml(item.id)}"><span class="outage-item-meta"><i class="legend-dot dot-${escapeHtml(item.status)}"></i>${escapeHtml(statusLabels[item.status] || '')}<small>${escapeHtml(item.district)}</small></span><strong>${escapeHtml(item.title)}</strong><span>${escapeHtml(item.address)}</span><small>${escapeHtml(typeLabels[item.type] || '')} · ${escapeHtml(dateLabel(item.start_at))}</small></button>`).join('');
      listElement.querySelectorAll('[data-outage-id]').forEach(button => button.addEventListener('click', () => {
        const id = button.dataset.outageId;
        const marker = markers.get(id);
        if (marker && map) { map.setView(marker.getLatLng(), 15, { animate: true }); marker.openPopup(); }
      }));
    };

    const render = () => {
      const filtered = getFiltered();
      renderList(filtered);
      markers.forEach((marker, id) => {
        const visible = filtered.some(item => item.id === id);
        if (map && visible && !map.hasLayer(marker)) marker.addTo(map);
        if (map && !visible && map.hasLayer(marker)) map.removeLayer(marker);
      });
      if (map && filtered.length === 1) {
        const point = filtered[0];
        map.setView([point.lat, point.lng], 14);
      }
    };

    [searchInput, districtSelect, statusSelect].forEach(element => element?.addEventListener('input', render));
    [districtSelect, statusSelect].forEach(element => element?.addEventListener('change', render));

    fetch(mapElement.dataset.feed || '/public/php/outages-feed.php', { headers: { Accept: 'application/json' }, cache: 'no-store' })
      .then(response => { if (!response.ok) throw new Error('feed unavailable'); return response.json(); })
      .then(data => {
        if (!data || data.ok !== true || !Array.isArray(data.notices)) throw new Error('invalid feed');
        records = data.notices.filter(item => Number.isFinite(Number(item.lat)) && Number.isFinite(Number(item.lng)));
        if (updatedElement) updatedElement.textContent = data.updated_at ? `Обновлено: ${dateLabel(data.updated_at)}` : 'Данные реестра';
        if (map) {
          records.forEach(item => {
            const color = item.status === 'active' ? '#d34b4b' : (item.status === 'planned' ? '#d69a2b' : '#4a8b78');
            const marker = L.circleMarker([Number(item.lat), Number(item.lng)], { radius: 7, color: '#ffffff', weight: 2.5, fillColor: color, fillOpacity: .96, opacity: 1 });
            const popup = `<div class="outage-popup"><strong>${escapeHtml(item.title)}</strong><span>${escapeHtml(item.address)}</span><small>${escapeHtml(statusLabels[item.status] || '')} · ${escapeHtml(typeLabels[item.type] || '')}</small><small>${escapeHtml(dateLabel(item.start_at))}</small><a href="${escapeHtml(item.source_url)}" target="_blank" rel="noopener">Источник сообщения ↗</a></div>`;
            marker.bindPopup(popup);
            markers.set(item.id, marker);
          });
        }
        render();
      })
      .catch(() => {
        if (updatedElement) updatedElement.textContent = 'Не удалось обновить реестр';
        feedError = true;
        records = [];
        render();
      });
  }

  document.addEventListener('DOMContentLoaded', () => {
    initCalculator();
    initOutageMap();
  });
})();
