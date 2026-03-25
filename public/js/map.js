// ========================
//  INISIALISASI MAP
// ========================
const map = L.map("map").setView([-0.7899, 103.67], 6);

L.tileLayer("https://tile.openstreetmap.org/{z}/{x}/{y}.png", {
  maxZoom: 19,
  attribution: "&copy; OpenStreetMap",
}).addTo(map);

// ========================
//  ICONS
// ========================

// Color Markers
const icons = {
  normal: L.icon({
    iconUrl: "/img/cctv.png",
    iconSize: [40, 40],
    iconAnchor: [12, 40],
    popupAnchor: [7, -30],
  }),
  small: L.icon({
    iconUrl: "/img/cctv.png",
    iconSize: [20, 20],
    iconAnchor: [6, 30],
    popupAnchor: [7, -30],
  }),
};

// ========================
//  DATA MARKERS (Tingkat Rapi!)
// ========================
async function loadMarkers() {
  try {
    const response = await fetch("/beranda/map/data");

    if (!response.ok) {
      throw new Error(`HTTP error ${response.status}`);
    }

    const responseData = await response.json();
    const markersData = responseData.markers; // ⬅️ penting

    const markers = [];
    const markerCluster = L.markerClusterGroup();

    markersData.forEach((item) => {
      const marker = L.marker([item.latitude, item.longitude], {
        icon: icons.small,
      }).bindPopup(`
        <div class="text-center">
          <b>${item.title}</b><br>
          STA ${item.sta}<br><br>
          <button class="btn btn-primary btn-sm"
            onclick="openVideoModal('${item.stream}')">
            Lihat Streaming
          </button>
        </div>
      `);

      markerCluster.addLayer(marker);
      markers.push(marker); // ✅ WAJIB
    });

    map.addLayer(markerCluster);

    // ========================
    //  AUTO CHANGE ICON ON ZOOM
    // ========================
    map.on("zoomend", function () {
      const zoom = map.getZoom();
      const icon = zoom < 8 ? icons.small : icons.normal;

      markers.forEach((marker) => {
        marker.setIcon(icon);
      });
    });
  } catch (error) {
    console.error("Gagal load marker:", error);
  }
}

// 🔥 PANGGIL SEKALI
loadMarkers();

// =============================
//  LOAD GEOJSON POLYLINE
// =============================
// async function loadPolylines() {
//   try {
//     const response = await fetch("/beranda/map/data");

//     const result = await response.json();

//     // ambil polylines dari response
//     const polylines = result.polylines;

//     polylines.forEach(async (item) => {
//       try {
//         // fetch geojson per polyline
//         const geoRes = await fetch("/data/" + item.file);
//         const geoJson = await geoRes.json();

//         L.geoJSON(geoJson, {
//           style: {
//             color: item.warna || "blue",
//             weight: 4,
//           },
//           onEachFeature: function (feature, layer) {
//             layer.bindPopup(`
//               <div>
//                 <b>${item.nama_ruas}</b><br>
//                 Kode Ruas : ${item.kode_ruas}
//               </div>
//             `);

//             // optional: klik polyline → load detail
//             layer.on("click", () => {
//               test(item.kode_ruas); // fungsi popup modal Anda
//             });
//           },
//         }).addTo(map);
//       } catch (geoErr) {
//         console.error("Gagal load GeoJSON:", item.file, geoErr);
//       }
//     });
//   } catch (err) {
//     console.error("Gagal load polylines dari DB:", err);
//   }
// }

// loadPolylines();

async function loadPolylines() {
  try {
    const response = await fetch("/beranda/map/data");
    const result = await response.json();
    const polylines = result.polylines;

    polylines.forEach(async (item) => {
      try {
        const geoRes = await fetch("/data/" + item.file);
        const geoJson = await geoRes.json();

        L.geoJSON(geoJson, {
          style: {
            color: item.warna || "blue",
            weight: 3,
          },

          onEachFeature: function (feature, layer) {
            // klik polyline
            layer.on("click", function () {
              // ambil data berdasarkan kode polyline
              test(item.kode_polyline);

              // buka modal
              $("#modalPolyline").modal("show");
            });
          },
        }).addTo(map);
      } catch (geoErr) {
        console.error("Gagal load GeoJSON:", item.file, geoErr);
      }
    });
  } catch (err) {
    console.error("Gagal load polylines dari DB:", err);
  }
}

loadPolylines();

// =============================
//  MODAL STREAMING FUNCTION
// =============================
function openVideoModal(url) {
  document.getElementById("videoFrame").src = url;
  $("#videoModal").modal("show");
}

$("#videoModal").on("hidden.bs.modal", function () {
  document.getElementById("videoFrame").src = "";
});
