(function () {
    const DEFAULT_COORDINATE = [-2.548926, 118.0148634]; // Pusat geografis Indonesia
    const DEFAULT_ZOOM = 5;
    const FOCUSED_ZOOM = 15;

    const withFixed = (value, precision = 6) => {
        if (!Number.isFinite(value)) {
            return '';
        }

        return Number(value).toFixed(precision);
    };

    const parseCoordinate = (value) => {
        const number = parseFloat(value);
        return Number.isFinite(number) ? number : null;
    };

    const buildKey = (latName, lngName) => `${latName}::${lngName}`;

    const mapRegistry = new Map();

    const initLocationPicker = (container) => {
        const latName = container.dataset.targetLat;
        const lngName = container.dataset.targetLng;

        if (!latName || !lngName) {
            return;
        }

        const latInput = document.querySelector(`[name="${latName}"]`);
        const lngInput = document.querySelector(`[name="${lngName}"]`);

        if (!latInput || !lngInput) {
            return;
        }

        const initialLat = parseCoordinate(container.dataset.initialLat);
        const initialLng = parseCoordinate(container.dataset.initialLng);
        const hasInitial = Number.isFinite(initialLat) && Number.isFinite(initialLng);

        const map = L.map(container).setView(
            hasInitial ? [initialLat, initialLng] : DEFAULT_COORDINATE,
            hasInitial ? FOCUSED_ZOOM : DEFAULT_ZOOM
        );

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        let marker = null;

        const updateMarker = (latitude, longitude, panToPosition = false) => {
            if (!Number.isFinite(latitude) || !Number.isFinite(longitude)) {
                return;
            }

            if (!marker) {
                marker = L.marker([latitude, longitude]).addTo(map);
            } else {
                marker.setLatLng([latitude, longitude]);
            }

            if (panToPosition) {
                map.setView([latitude, longitude], FOCUSED_ZOOM);
            }
        };

        if (hasInitial) {
            updateMarker(initialLat, initialLng, true);
        }

        const syncInputs = (latitude, longitude, panToPosition = false) => {
            latInput.value = withFixed(latitude);
            lngInput.value = withFixed(longitude);
            updateMarker(latitude, longitude, panToPosition);
        };

        map.on('click', (event) => {
            syncInputs(event.latlng.lat, event.latlng.lng, true);
        });

        const handleInputChange = () => {
            const latitude = parseCoordinate(latInput.value);
            const longitude = parseCoordinate(lngInput.value);

            if (Number.isFinite(latitude) && Number.isFinite(longitude)) {
                updateMarker(latitude, longitude, true);
            }
        };

        ['change', 'blur'].forEach((eventName) => {
            latInput.addEventListener(eventName, handleInputChange);
            lngInput.addEventListener(eventName, handleInputChange);
        });

        mapRegistry.set(buildKey(latName, lngName), {
            map,
            syncInputs,
        });
    };

    const attachGeolocation = () => {
        const buttons = document.querySelectorAll('.js-use-my-location');

        buttons.forEach((button) => {
            button.addEventListener('click', () => {
                if (!navigator.geolocation) {
                    window.alert('Peramban tidak mendukung geolokasi.');
                    return;
                }

                const latName = button.dataset.targetLat;
                const lngName = button.dataset.targetLng;

                if (!latName || !lngName) {
                    return;
                }

                const latInput = document.querySelector(`[name="${latName}"]`);
                const lngInput = document.querySelector(`[name="${lngName}"]`);

                if (!latInput || !lngInput) {
                    return;
                }

                const originalText = button.innerHTML;
                button.disabled = true;
                button.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengambil lokasi...';

                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const latitude = parseFloat(position.coords.latitude.toFixed(6));
                        const longitude = parseFloat(position.coords.longitude.toFixed(6));

                        latInput.value = withFixed(latitude);
                        lngInput.value = withFixed(longitude);

                        const registryEntry = mapRegistry.get(buildKey(latName, lngName));
                        if (registryEntry) {
                            registryEntry.syncInputs(latitude, longitude, true);
                        }

                        button.disabled = false;
                        button.innerHTML = originalText;
                    },
                    () => {
                        button.disabled = false;
                        button.innerHTML = originalText;
                        window.alert('Tidak dapat mengambil lokasi saat ini.');
                    },
                    {
                        enableHighAccuracy: true,
                        timeout: 10000,
                        maximumAge: 0,
                    }
                );
            });
        });
    };

    document.addEventListener('DOMContentLoaded', () => {
        if (typeof L === 'undefined') {
            return;
        }

        document.querySelectorAll('.js-location-map').forEach(initLocationPicker);
        attachGeolocation();
    });
})();
