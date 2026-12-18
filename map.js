
document.addEventListener("DOMContentLoaded", function () {
    const mapElement = document.getElementById("library-map");
    if (!mapElement) return;
    const libraryCoords = [37.9838, 23.7275];

    
    const map = L.map("library-map").setView(libraryCoords, 15);
    L.tileLayer("https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png", {
        maxZoom: 19,
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
    }).addTo(map);

   
    L.marker(libraryCoords)
        .addTo(map)
        .bindPopup("<strong>Central Municipal Library</strong><br>Open Mon - Sat: 08:00 - 20:00")
        .openPopup();
});