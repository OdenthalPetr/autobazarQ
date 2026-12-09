// js/filters.js
// Skript pro filtrování vozů

document.addEventListener('DOMContentLoaded', function() {
    // Inicializace event listenerů
    const filterForm = document.getElementById('filter-form');
    const priceSliderMin = document.getElementById('price_slider_min');
    const priceSliderMax = document.getElementById('price_slider_max');
    const priceInputMin = document.getElementById('price_min');
    const priceInputMax = document.getElementById('price_max');
    
    const kmSliderMin = document.getElementById('km_min');
    const kmSliderMax = document.getElementById('km_max');
    
    const sortSelect = document.getElementById('sort-select');

    // Synchronizace price slideru s inputy
    if (priceSliderMin && priceSliderMax) {
        priceSliderMin.addEventListener('input', function() {
            let min = parseInt(this.value);
            let max = parseInt(priceSliderMax.value);
            
            if (min > max) {
                this.value = max;
            } else {
                priceInputMin.value = min;
                updatePriceDisplay();
            }
        });

        priceSliderMax.addEventListener('input', function() {
            let min = parseInt(priceSliderMin.value);
            let max = parseInt(this.value);
            
            if (max < min) {
                this.value = min;
            } else {
                priceInputMax.value = max;
                updatePriceDisplay();
            }
        });
    }

    // Synchronizace ceny s inputy
    if (priceInputMin) {
        priceInputMin.addEventListener('change', function() {
            let value = parseInt(this.value) || 0;
            priceSliderMin.value = value;
            updatePriceDisplay();
        });
    }

    if (priceInputMax) {
        priceInputMax.addEventListener('change', function() {
            let value = parseInt(this.value) || 2000000;
            priceSliderMax.value = value;
            updatePriceDisplay();
        });
    }

    // Synchronizace KM slideru
    if (kmSliderMin && kmSliderMax) {
        kmSliderMin.addEventListener('change', function() {
            let value = parseInt(this.value) || 0;
            document.getElementById('km_display').textContent = value.toLocaleString('cs-CZ') + ' km - ' + parseInt(kmSliderMax.value).toLocaleString('cs-CZ') + ' km';
        });

        kmSliderMax.addEventListener('change', function() {
            let value = parseInt(this.value) || 500000;
            document.getElementById('km_display').textContent = parseInt(kmSliderMin.value).toLocaleString('cs-CZ') + ' km - ' + value.toLocaleString('cs-CZ') + ' km';
        });
    }

    // Aplikování filtrů
    if (filterForm) {
        filterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            applyFilters();
        });

        // Reset filtru
        filterForm.addEventListener('reset', function() {
            setTimeout(() => {
                document.getElementById('price_display').textContent = '0 Kč - 2 000 000 Kč';
                document.getElementById('km_display').textContent = '0 km - 500 000 km';
            }, 0);
        });
    }

    // Řazení
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            applySorting(this.value);
        });
    }

    // Inicializace ceny
    updatePriceDisplay();
});

function updatePriceDisplay() {
    const min = parseInt(document.getElementById('price_min').value) || 0;
    const max = parseInt(document.getElementById('price_max').value) || 2000000;
    document.getElementById('price_display').textContent = 
        min.toLocaleString('cs-CZ') + ' Kč - ' + max.toLocaleString('cs-CZ') + ' Kč';
}

function applyFilters() {
    // Sbrat všechny filtry
    const filters = {
        price_min: document.getElementById('price_min').value,
        price_max: document.getElementById('price_max').value,
        rok_od: document.getElementById('rok_od').value,
        rok_do: document.getElementById('rok_do').value,
        km_min: document.getElementById('km_min').value,
        km_max: document.getElementById('km_max').value,
        palivo: getCheckedValues('input[name="palivo"]:checked'),
        prevodovka: getCheckedValues('input[name="prevodovka"]:checked'),
        s_zarukou: document.querySelector('input[name="s_zarukou"]').checked,
        s_financovani: document.querySelector('input[name="s_financovani"]').checked,
        bez_upravy: document.querySelector('input[name="bez_upravy"]').checked
    };

    // Odeslat filtry na server (AJAX)
    fetch('/api/filter-cars.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(filters)
    })
    .then(response => response.json())
    .then(data => {
        // Aktualizovat grid s vozy
        renderCars(data.cars);
        
        // Aktualizovat počet výsledků
        document.getElementById('results_info').textContent = 'Zobrazeno: ' + data.cars.length + ' vozů';
    })
    .catch(error => {
        console.error('Chyba při filtrování:', error);
    });
}

function getCheckedValues(selector) {
    const values = [];
    document.querySelectorAll(selector).forEach(checkbox => {
        values.push(checkbox.value);
    });
    return values;
}

function applySorting(sortType) {
    const carsGrid = document.getElementById('cars-grid');
    const cars = Array.from(carsGrid.querySelectorAll('.car-card-vozovka'));

    cars.sort((a, b) => {
        switch(sortType) {
            case 'price_asc':
                return parseInt(a.dataset.price) - parseInt(b.dataset.price);
            case 'price_desc':
                return parseInt(b.dataset.price) - parseInt(a.dataset.price);
            case 'km_asc':
                return parseInt(a.dataset.km) - parseInt(b.dataset.km);
            case 'year_desc':
                return parseInt(b.dataset.year) - parseInt(a.dataset.year);
            case 'newest':
            default:
                return parseInt(b.dataset.id) - parseInt(a.dataset.id);
        }
    });

    // Re-render
    carsGrid.innerHTML = '';
    cars.forEach(car => {
        carsGrid.appendChild(car);
    });
}

function renderCars(carsData) {
    const carsGrid = document.getElementById('cars-grid');
    carsGrid.innerHTML = '';

    if (carsData.length === 0) {
        carsGrid.innerHTML = '<p style="grid-column: 1/-1; text-align: center; color: #999; padding: 40px;">Bohužel, žádná vozidla neodpovídají vašim kritériím. Zkuste upravit filtry.</p>';
        return;
    }

    carsData.forEach(car => {
        const carCard = document.createElement('div');
        carCard.className = 'car-card-vozovka';
        carCard.dataset.id = car.id;
        carCard.dataset.price = car.cena;
        carCard.dataset.km = car.najete_km;
        carCard.dataset.year = car.rok;

        const badgeClass = car.featured ? 'DOPORUČENO' : (car.s_zarukou ? 'ZÁRUKA' : 'NOVINKA');
        const badgeHTML = `<span class="car-badge">${badgeClass}</span>`;

        carCard.innerHTML = `
            <div class="car-image-vozovka">
                <img src="${car.image_path || 'images/placeholder-car.jpg'}" alt="${car.marka} ${car.model}">
                ${badgeHTML}
            </div>
            <div class="car-info-vozovka">
                <h3><a href="detail-vozu.php?id=${car.id}">${car.marka} ${car.model} ${car.rok}</a></h3>
                <div class="car-specs-vozovka">
                    <span class="spec">📅 ${car.rok}</span>
                    <span class="spec">🔌 ${parseInt(car.najete_km).toLocaleString('cs-CZ')} km</span>
                    <span class="spec">⛽ ${translateFuel(car.palivo)}</span>
                    <span class="spec">⚙️ ${translateTransmission(car.prevodovka)}</span>
                </div>
                <p class="car-price-vozovka">${parseInt(car.cena).toLocaleString('cs-CZ')} Kč</p>
                <div class="car-actions-vozovka">
                    <a href="detail-vozu.php?id=${car.id}" class="btn btn-primary btn-sm">Podrobnosti</a>
                    <button class="btn btn-secondary btn-sm" onclick="requestPreview(${car.id})">Prohlídka</button>
                </div>
            </div>
        `;

        carsGrid.appendChild(carCard);
    });
}

function translateFuel(fuel) {
    const translations = {
        'benzin': 'Benzín',
        'diesel': 'Diesel',
        'lpg': 'LPG',
        'hybrid': 'Hybrid',
        'elektro': 'Elektro'
    };
    return translations[fuel] || fuel;
}

function translateTransmission(transmission) {
    const translations = {
        'manual': 'Manuál',
        'automat': 'Automat',
        'cvt': 'CVT'
    };
    return translations[transmission] || transmission;
}
