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
    iconSize: [12, 20],
    iconAnchor: [6, 30],
    popupAnchor: [7, -30],
  }),
};

// ========================
//  DATA MARKERS (Tingkat Rapi!)
// ========================
// Tinggal tambah data baru di sini 👍
const markersData = [
  {
    title: "Palembang - Betung 3",
    sta: "104+500",
    coords: [-2.829706, 104.280172],
    stream: "https://rtsp.me/embed/7AiAhDz8/",
    color: "red",
  },
  {
    title: "Palembang - Betung 3",
    sta: "106+450",
    coords: [-2.828303, 104.262889],
    stream: "https://rtsp.me/embed/YGhES2aB/",
    color: "red",
  },
  {
    title: "Palembang - Betung 3",
    sta: "107+875",
    coords: [-2.82775, 104.250108],
    stream: "https://rtsp.me/embed/35D9HQzr/",
    color: "red",
  },
  {
    title: "Palembang - Betung 3",
    sta: "110+925",
    coords: [-2.829858, 104.223031],
    stream: "https://rtsp.me/embed/65r4rr26/",
    color: "red",
  },
  {
    title: "Palembang - Betung 3",
    sta: "111+325",
    coords: [-2.830883, 104.219581],
    stream: "https://rtsp.me/embed/Er7ERQZh/",
    color: "red",
  },
  {
    title: "Palembang - Betung 3",
    sta: "IC Pangkalan Balai",
    coords: [-2.837442, 104.3643],
    stream: "https://rtsp.me/embed/Y4Adh2r8/",
    color: "red",
  },
];

// ========================
//  RENDER MARKERS OTOMATIS
// ========================
const markers = [];
const markerCluster = L.markerClusterGroup();

markersData.forEach((item) => {
  const marker = L.marker(item.coords, { icon: icons.small }).bindPopup(`
      <div class="text-center">
            <b>${item.title}</b><br>
            STA ${item.sta}<br>
            <button class="btn btn-primary btn-sm"
                data-url="${item.stream}"
                onclick="openVideoModal(this.dataset.url)">
                Lihat Streaming
            </button>
      </div>
        `);

  markerCluster.addLayer(marker);

  markers.push({
    marker: marker,
    color: item.color,
  });
});

// TAMBAHKAN KE MAP
map.addLayer(markerCluster);

// ========================
//  AUTO CHANGE ICON ON ZOOM
// ========================
map.on("zoomend", function () {
  const zoom = map.getZoom();

  markers.forEach((item) => {
    const icon = zoom < 8 ? icons.small : icons.normal;

    item.marker.setIcon(icon);
  });
});

// =============================
//  LOAD GEOJSON POLYLINE
// =============================
const polylineFiles = [
  // {
  //   url: "/data/bakauheniterbanggibesar.geojson",
  //   color: "green",
  //   kodeRuas: 15,
  //   popup: "<b>Palembang - Betung</b><br>Panjang: 70 km<br>Status: Progres 80%",
  // },
  // {
  //   url: "/data/bangkinankotokampar.geojson",
  //   color: "green",
  //   kodeRuas: 13,
  //   popup: "<b>Betung - Jambi</b><br>Panjang: 120 km<br>Status: Progres 65%",
  // },
  // {
  //   url: "/data/bengkulupenanjung.geojson",
  //   color: "green",
  //   popup:
  //     "<b>Simpang Cepu - Pangkalan</b><br>Panjang: 95 km<br>Status: Progres 45%",
  // },
  // {
  //   url: "/data/betejam.geojson",
  //   color: "blue",
  //   popup:
  //     "<b>Pekanbaru - Batas Riau</b><br>Panjang: 60 km<br>Status: Progres 90%",
  // },
  // {
  //   url: "/data/binjaibrandan.geojson",
  //   color: "green",
  //   popup:
  //     "<b>Pekanbaru - Batas Riau</b><br>Panjang: 60 km<br>Status: Progres 90%",
  // },
  // {
  //   url: "/data/indralayaprabumulih.geojson",
  //   color: "green",
  //   popup:
  //     "<b>Pekanbaru - Batas Riau</b><br>Panjang: 60 km<br>Status: Progres 90%",
  // },
  // {
  //   url: "/data/indrapurakisaran.geojson",
  //   color: "green",
  //   popup:
  //     "<b>Pekanbaru - Batas Riau</b><br>Panjang: 60 km<br>Status: Progres 90%",
  // },
  // {
  //   url: "/data/junctionpalembang.geojson",
  //   color: "green",
  //   popup:
  //     "<b>Pekanbaru - Batas Riau</b><br>Panjang: 60 km<br>Status: Progres 90%",
  // },
  // {
  //   url: "/data/kualatebingparapat.geojson",
  //   color: "blue",
  //   popup:
  //     "<b>Pekanbaru - Batas Riau</b><br>Panjang: 60 km<br>Status: Progres 90%",
  // },
  {
    url: "/data/medanbinjai.geojson",
    color: "green",
    kodeRuas: 1,
    popup:
      "<b>Pekanbaru - Batas Riau</b><br>Panjang: 60 km<br>Status: Progres 90%",
  },
  // {
  //   url: "/data/palembangindralaya.geojson",
  //   color: "green",
  //   popup:
  //     "<b>Pekanbaru - Batas Riau</b><br>Panjang: 60 km<br>Status: Progres 90%",
  // },
  // {
  //   url: "/data/paltung.geojson",
  //   color: "blue",
  //   popup:
  //     "<b>Pekanbaru - Batas Riau</b><br>Panjang: 60 km<br>Status: Progres 90%",
  // },
  // {
  //   url: "/data/pekanbaru.geojson",
  //   color: "blue",
  //   popup:
  //     "<b>Pekanbaru - Batas Riau</b><br>Panjang: 60 km<br>Status: Progres 90%",
  // },
  // {
  //   url: "/data/pekanbarubangkinang.geojson",
  //   color: "green",
  //   popup:
  //     "<b>Pekanbaru - Batas Riau</b><br>Panjang: 60 km<br>Status: Progres 90%",
  // },
  // {
  //   url: "/data/pekanbarudumai.geojson",
  //   color: "green",
  //   popup:
  //     "<b>Pekanbaru - Batas Riau</b><br>Panjang: 60 km<br>Status: Progres 90%",
  // },
  // {
  //   url: "/data/sicipa.geojson",
  //   color: "green",
  //   popup:
  //     "<b>Pekanbaru - Batas Riau</b><br>Panjang: 60 km<br>Status: Progres 90%",
  // },
  // {
  //   url: "/data/siglibanda.geojson",
  //   color: "blue",
  //   popup:
  //     "<b>Pekanbaru - Batas Riau</b><br>Panjang: 60 km<br>Status: Progres 90%",
  // },
  // {
  //   url: "/data/terbanggipematangagung.geojson",
  //   color: "green",
  //   popup:
  //     "<b>Pekanbaru - Batas Riau</b><br>Panjang: 60 km<br>Status: Progres 90%",
  // },
];

polylineFiles.forEach((file) => {
  fetch(file.url)
    .then((res) => res.json())
    .then((geo) => {
      L.geoJSON(geo, {
        style: {
          color: file.color,
          weight: 4,
        },
        onEachFeature: function (feature, layer) {
          layer.bindPopup(file.popup);

          // layer.on("click", function () {
          //   map.flyToBounds(layer.getBounds(), {
          //     padding: [50, 50],
          //     maxZoom: 11,
          //   });
          // });
        },
      }).addTo(map);
    })
    .catch((err) => console.error("Gagal membaca GeoJSON:", err));
});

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
