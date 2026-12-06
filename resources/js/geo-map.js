import L from 'leaflet';
import 'leaflet/dist/leaflet.css';

function createPinIcon(color = '#0F6B6B') {
    return L.divIcon({
        className: 'custom-map-pin',
        html: `
            <div style="display:flex;flex-direction:column;align-items:center;transform:translate(-50%, -100%);">
                <div style="background-color:${color};width:26px;height:26px;border-radius:50%;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 6px rgba(15,45,74,0.35);border:2px solid white;">
                    <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                        <circle cx="12" cy="10" r="3"/>
                    </svg>
                </div>
                <div style="width:2px;height:5px;background-color:${color};"></div>
            </div>
        `,
        iconSize: [26, 31],
        iconAnchor: [13, 31],
        popupAnchor: [0, -31],
    });
}

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#39;');
}

function initSingleMap(root) {
    const canvas = root.querySelector('[data-map-canvas]');
    if (!canvas || canvas.dataset.initialized === 'true') {
        return;
    }
    canvas.dataset.initialized = 'true';

    const defaultLat = parseFloat(root.dataset.lat || '9.8');
    const defaultLng = parseFloat(root.dataset.lng || '123.8');
    const defaultZoom = parseInt(root.dataset.zoom || '13', 10);
    const selectable = root.dataset.selectable === 'true';
    const draggablePin = root.dataset.draggablePin !== 'false';
    const showBarangays = root.dataset.showBarangays === 'true';
    const geoJsonUrl = root.dataset.geojsonUrl || '/geojson/loon-barangays';
    const pinOnPolygonClick = root.dataset.pinOnPolygonClick !== 'false';

    const latInput = root.dataset.latInput
        ? document.querySelector(root.dataset.latInput)
        : null;
    const lngInput = root.dataset.lngInput
        ? document.querySelector(root.dataset.lngInput)
        : null;
    const coordsPill = root.querySelector('[data-coords-pill]');
    const coordsText = root.querySelector('[data-coords-text]');
    const copyBtn = root.querySelector('[data-map-copy]');
    const externalCoordsEl = root.dataset.coordsOutput
        ? document.querySelector(root.dataset.coordsOutput)
        : null;
    const externalCoordsWrap = root.dataset.coordsWrap
        ? document.querySelector(root.dataset.coordsWrap)
        : null;
    const inspectorRoot = root.dataset.barangayInspector
        ? document.querySelector(root.dataset.barangayInspector)
        : null;

    const map = L.map(canvas, {
        center: [defaultLat, defaultLng],
        zoom: defaultZoom,
        zoomControl: false,
    });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution:
            '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19,
    }).addTo(map);

    const markersLayer = L.layerGroup().addTo(map);
    const markersScript = root.querySelector('script[data-map-markers]');
    if (markersScript) {
        try {
            const markers = JSON.parse(markersScript.textContent || '[]');
            markers.forEach((m) => {
                if (m.latitude == null || m.longitude == null) return;
                const marker = L.marker([m.latitude, m.longitude], {
                    icon: createPinIcon(m.color || '#0F2D4A'),
                });
                if (m.title || m.description) {
                    const descHtml = m.description
                        ? `<p style="font-size:12px;opacity:0.75;margin:0;">${escapeHtml(m.description)}</p>`
                        : '';
                    marker.bindPopup(
                        `<div style="font-family:inherit;min-width:180px;"><p style="font-weight:600;font-size:13px;margin:0 0 4px 0;">${escapeHtml(m.title || '')}</p>${descHtml}</div>`
                    );
                }
                markersLayer.addLayer(marker);
            });
        } catch {
            // Ignore malformed JSON marker payloads
        }
    }

    let pinMarker = null;
    let currentPin = null;
    let selectedPsgc = null;
    let geoJsonLayer = null;

    function updatePinDisplay(lat, lng) {
        const roundedLat = parseFloat(Number(lat).toFixed(6));
        const roundedLng = parseFloat(Number(lng).toFixed(6));
        currentPin = { lat: roundedLat, lng: roundedLng };

        if (latInput) latInput.value = String(roundedLat);
        if (lngInput) lngInput.value = String(roundedLng);

        const formatted = `${roundedLat.toFixed(6)}, ${roundedLng.toFixed(6)}`;
        if (coordsText) coordsText.textContent = formatted;
        if (coordsPill) coordsPill.classList.remove('hidden');

        if (externalCoordsEl) {
            externalCoordsEl.textContent = `${roundedLat.toFixed(6)}° N, ${roundedLng.toFixed(6)}° E`;
        }
        if (externalCoordsWrap) {
            externalCoordsWrap.classList.remove('hidden');
        }
    }

    function setPin(lat, lng) {
        updatePinDisplay(lat, lng);

        if (!pinMarker) {
            pinMarker = L.marker([lat, lng], {
                icon: createPinIcon('#B91C1C'),
                draggable: selectable && draggablePin,
            }).addTo(map);

            pinMarker.on('dragend', () => {
                const pos = pinMarker.getLatLng();
                updatePinDisplay(pos.lat, pos.lng);
            });
        } else {
            pinMarker.setLatLng([lat, lng]);
        }
    }

    const initPinLat = root.dataset.pinLat ? parseFloat(root.dataset.pinLat) : NaN;
    const initPinLng = root.dataset.pinLng ? parseFloat(root.dataset.pinLng) : NaN;
    if (!Number.isNaN(initPinLat) && !Number.isNaN(initPinLng)) {
        setPin(initPinLat, initPinLng);
    }

    if (selectable) {
        map.on('click', (e) => {
            setPin(e.latlng.lat, e.latlng.lng);
        });
    }

    function renderBarangayStyles() {
        if (!geoJsonLayer) return;
        geoJsonLayer.setStyle((feature) => {
            const psgc =
                feature?.properties?.adm4_psgc ||
                feature?.properties?.ADM4_PCODE ||
                '';
            const isSelected = selectedPsgc && psgc === selectedPsgc;
            return {
                fillColor: isSelected ? '#0F6B6B' : '#0F2D4A',
                weight: isSelected ? 2.5 : 1.25,
                opacity: isSelected ? 0.95 : 0.7,
                color: isSelected ? '#0B4F4F' : '#0F2D4A',
                fillOpacity: isSelected ? 0.28 : 0.06,
            };
        });
    }

    function updateInspector(selection) {
        if (!inspectorRoot) return;
        const emptyEl = inspectorRoot.querySelector('[data-inspector-empty]');
        const filledEl = inspectorRoot.querySelector('[data-inspector-filled]');
        const clearBtn = inspectorRoot.querySelector('[data-barangay-clear]');

        if (!selection) {
            if (emptyEl) emptyEl.classList.remove('hidden');
            if (filledEl) filledEl.classList.add('hidden');
            if (clearBtn) clearBtn.classList.add('hidden');
            return;
        }

        const setField = (attr, val) => {
            const el = inspectorRoot.querySelector(`[data-inspector-${attr}]`);
            if (el) el.textContent = val;
        };

        setField('name', selection.name);
        setField('psgc', selection.psgc_code || '—');
        setField('pcode', selection.pcode || '—');
        setField('area', selection.area_sqkm ? `${selection.area_sqkm} km²` : '—');

        if (emptyEl) emptyEl.classList.add('hidden');
        if (filledEl) filledEl.classList.remove('hidden');
        if (clearBtn) clearBtn.classList.remove('hidden');
    }

    if (showBarangays && geoJsonUrl) {
        fetch(geoJsonUrl)
            .then((res) => (res.ok ? res.json() : null))
            .then((data) => {
                if (!data) return;
                geoJsonLayer = L.geoJSON(data, {
                    style: () => ({
                        fillColor: '#0F2D4A',
                        weight: 1.25,
                        opacity: 0.7,
                        color: '#0F2D4A',
                        fillOpacity: 0.06,
                    }),
                    onEachFeature: (feature, fLayer) => {
                        const name =
                            feature.properties?.adm4_en ||
                            feature.properties?.ADM4_EN ||
                            feature.properties?.name ||
                            'Barangay';

                        fLayer.bindTooltip(name, {
                            sticky: true,
                            direction: 'top',
                            className: 'barangay-map-tooltip',
                        });

                        fLayer.on('click', (e) => {
                            const psgc =
                                feature.properties?.adm4_psgc ||
                                feature.properties?.ADM4_PCODE ||
                                '';
                            selectedPsgc = psgc;
                            renderBarangayStyles();
                            updateInspector({
                                name,
                                psgc_code: psgc,
                                pcode: feature.properties?.ADM4_PCODE || '',
                                area_sqkm: feature.properties?.area_sqkm ?? 0,
                            });

                            if (selectable && pinOnPolygonClick) {
                                setPin(e.latlng.lat, e.latlng.lng);
                            }
                        });
                    },
                }).addTo(map);
            })
            .catch(() => {});
    }

    root.querySelector('[data-map-zoom-in]')?.addEventListener('click', () => {
        map.zoomIn();
    });
    root.querySelector('[data-map-zoom-out]')?.addEventListener('click', () => {
        map.zoomOut();
    });
    root.querySelector('[data-map-reset]')?.addEventListener('click', () => {
        map.setView([defaultLat, defaultLng], defaultZoom);
    });

    if (copyBtn) {
        copyBtn.addEventListener('click', () => {
            if (!currentPin) return;
            navigator.clipboard?.writeText(`${currentPin.lat}, ${currentPin.lng}`);
            const copyIcon = copyBtn.querySelector('[data-copy-icon]');
            const checkIcon = copyBtn.querySelector('[data-check-icon]');
            copyIcon?.classList.add('hidden');
            checkIcon?.classList.remove('hidden');
            setTimeout(() => {
                copyIcon?.classList.remove('hidden');
                checkIcon?.classList.add('hidden');
            }, 1800);
        });
    }

    const mapId = root.id;
    if (mapId) {
        document
            .querySelectorAll(`[data-map-fit="${mapId}"]`)
            .forEach((btn) => {
                btn.addEventListener('click', () => {
                    map.setView([defaultLat, defaultLng], defaultZoom);
                });
            });

        document
            .querySelectorAll(`[data-map-preset="${mapId}"]`)
            .forEach((btn) => {
                btn.addEventListener('click', () => {
                    const lat = parseFloat(btn.dataset.presetLat || '9.8');
                    const lng = parseFloat(btn.dataset.presetLng || '123.8');
                    const zoom = parseInt(btn.dataset.presetZoom || '15', 10);
                    map.setView([lat, lng], zoom);
                    if (selectable) {
                        setPin(lat, lng);
                    }
                });
            });

        document
            .querySelectorAll(`[data-barangay-select-map="${mapId}"]`)
            .forEach((select) => {
                select.addEventListener('change', () => {
                    const option = select.selectedOptions?.[0];
                    if (!option) return;
                    const lat = parseFloat(option.dataset.lat || '');
                    const lng = parseFloat(option.dataset.lng || '');
                    if (!Number.isNaN(lat) && !Number.isNaN(lng)) {
                        map.setView([lat, lng], 15);
                        if (selectable) {
                            setPin(lat, lng);
                        }
                    }
                });
            });
    }

    if (inspectorRoot) {
        inspectorRoot
            .querySelector('[data-barangay-clear]')
            ?.addEventListener('click', () => {
                selectedPsgc = null;
                renderBarangayStyles();
                updateInspector(null);
            });
    }
}

export function initGeoMaps() {
    document.querySelectorAll('[data-geo-map]').forEach(initSingleMap);
}
