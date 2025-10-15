//used validator: https://jsvalidator.com/

function initChinaMap() {
    const mapContainer = document.getElementById('chinaMap');
    if (!mapContainer) return;

    const chinaMap = L.map('chinaMap').setView([39.9042, 116.4074], 5);

    try {
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(chinaMap);
    } catch (error) {
        console.error('Map initialization failed:', error);
    }

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(chinaMap);

    const beijingMarker = L.marker([39.9042, 116.4074]).addTo(chinaMap)
        .bindPopup('<b>Beijing</b><br>Capital of China');

    setTimeout(() => {
        chinaMap.flyTo([31.2304, 121.4737], 10, {
            duration: 2,
            easeLinearity: 0.25
        });
        
        L.marker([31.2304, 121.4737]).addTo(chinaMap)
            .bindPopup('<b>Shanghai</b><br>Financial hub of China');
    }, 3000);
}

document.addEventListener('DOMContentLoaded', () => {
    if(document.getElementById('chinaMap')) {
        initChinaMap();
        window.addEventListener('resize', () => {
            chinaMap.invalidateSize();
        });
    }
});

function toggleNav(){
    const nav = document.querySelector('nav');
    nav.classList.toggle('open');
}