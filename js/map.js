
// ==================================================
// 1. INISIALISASI PETA
// ==================================================

const map = L.map('map').setView([-7.7167, 110.3550], 11);


// ==================================================
// 2. BASEMAP OPENSTREETMAP
// ==================================================

const osm = L.tileLayer(
    'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
    {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }
).addTo(map);


// ==================================================
// 3. BATAS KECAMATAN DARI GEOSERVER
// ==================================================

const batasKecamatan = L.tileLayer.wms(
    'http://localhost:8080/geoserver/responsi/wms',
    {
        layers: 'responsi:sleman_kec',
        format: 'image/png',
        transparent: true,
        version: '1.1.1'
    }
).addTo(map);


// ==================================================
// 4. LAYER TITIK SPAB
// ==================================================

const layerSPAB = L.layerGroup().addTo(map);

let seluruhDataSPAB = [];
let daftarMarker = [];


// ==================================================
// 5. ELEMEN HTML
// ==================================================

const inputCari = document.getElementById('cariSekolah');
const filterKecamatan = document.getElementById('filterKecamatan');
const filterBentuk = document.getElementById('filterBentuk');
const tombolReset = document.getElementById('resetFilter');

const totalSekolah = document.getElementById('totalSekolah');
const totalKecamatan = document.getElementById('totalKecamatan');
const jumlahTampil = document.getElementById('jumlahTampil');
const statusData = document.getElementById('statusData');


// ==================================================
// 6. PEMERIKSAAN ELEMEN HTML
// ==================================================

const elemenWajib = [
    inputCari,
    filterKecamatan,
    filterBentuk,
    tombolReset,
    totalSekolah,
    totalKecamatan,
    jumlahTampil,
    statusData
];

if (elemenWajib.some(elemen => !elemen)) {
    throw new Error('Ada ID elemen HTML yang tidak ditemukan. Periksa index.php.');
}


// ==================================================
// 7. PENGAMAN POPUP
// ==================================================

function escapeHTML(value) {
    return String(value ?? '').replace(/[&<>"']/g, function(char) {
        return {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        }[char];
    });
}


// ==================================================
// 8. MEMBACA KOORDINAT
// ==================================================

function ubahKoordinat(value) {
    if (value === null || value === undefined || value === '') {
        return NaN;
    }

    // Mengubah nilai koordinat menjadi angka
    return Number(String(value).trim().replace(',', '.'));
}


function koordinatValid(longitude, latitude) {
    return (
        Number.isFinite(longitude) &&
        Number.isFinite(latitude) &&
        longitude >= -180 &&
        longitude <= 180 &&
        latitude >= -90 &&
        latitude <= 90
    );
}


// ==================================================
// 9. MEMBUAT FILTER
// ==================================================

function buatPilihanFilter(data) {

    const daftarKecamatan = [
        ...new Set(
            data.map(item => item.kecamatan).filter(Boolean)
        )
    ].sort();

    const daftarBentuk = [
        ...new Set(
            data.map(item => item.bentuk_pen).filter(Boolean)
        )
    ].sort();

    filterKecamatan.innerHTML =
        '<option value="">Semua Kecamatan</option>';

    filterBentuk.innerHTML =
        '<option value="">Semua Jenjang</option>';

    daftarKecamatan.forEach(kecamatan => {
        const option = document.createElement('option');
        option.value = kecamatan;
        option.textContent = kecamatan;
        filterKecamatan.appendChild(option);
    });

    daftarBentuk.forEach(bentuk => {
        const option = document.createElement('option');
        option.value = bentuk;
        option.textContent = bentuk;
        filterBentuk.appendChild(option);
    });

    totalKecamatan.textContent = daftarKecamatan.length;
}


// ==================================================
// 10. POPUP INFORMASI SEKOLAH
// ==================================================

function buatPopup(item) {

    return `
        <div class="popup-content">
            <div class="popup-title">
                ${escapeHTML(item.nama_pen)}
            </div>

            <hr>

            <b>ID Sekolah:</b> ${escapeHTML(item.objectid)}<br>
            <b>Bentuk Pendidikan:</b> ${escapeHTML(item.bentuk_pen)}<br>
            <b>Status:</b> ${escapeHTML(item.status_pen)}<br>
            <b>Kecamatan:</b> ${escapeHTML(item.kecamatan)}<br>
            <b>Desa:</b> ${escapeHTML(item.desa)}<br>
            <b>Dusun:</b> ${escapeHTML(item.dusun)}<br>
            <b>Tahun:</b> ${escapeHTML(item.tahun)}<br>
            <b>Ancaman Bencana:</b> ${escapeHTML(item.ancaman)}
        </div>
    `;
}


// ==================================================
// 11. MEMBUAT TITIK SPAB
// ==================================================

function buatMarker(data) {

    layerSPAB.clearLayers();
    daftarMarker = [];

    let koordinatDitolak = 0;

    data.forEach(function(item) {

        const longitude = ubahKoordinat(item.x);
        const latitude = ubahKoordinat(item.y);

        // Memeriksa koordinat
        if (!koordinatValid(longitude, latitude)) {

            koordinatDitolak++;

            console.warn(
                'Koordinat tidak dapat digunakan:',
                item.nama_pen,
                item.x,
                item.y
            );

            return;
        }

        // Membuat titik menggunakan CircleMarker
        const marker = L.circleMarker(
            [latitude, longitude],
            {
                radius: 7,
                color: '#ffffff',
                weight: 2,
                opacity: 1,
                fillColor: '#e63946',
                fillOpacity: 0.95
            }
        );

        // Popup informasi
        marker.bindPopup(buatPopup(item));

        // Tooltip nama sekolah
        marker.bindTooltip(
            escapeHTML(item.nama_pen),
            {
                direction: 'top',
                offset: [0, -7]
            }
        );

        // Memasukkan titik ke peta
        marker.addTo(layerSPAB);

        daftarMarker.push({
            marker: marker,
            data: item
        });
    });

    jumlahTampil.textContent = daftarMarker.length;

    console.log('Jumlah data hasil filter:', data.length);
    console.log('Jumlah titik berhasil dibuat:', daftarMarker.length);
    console.log('Jumlah koordinat ditolak:', koordinatDitolak);

    return daftarMarker.length;
}


// ==================================================
// 12. FILTER DATA
// ==================================================

function terapkanFilter() {

    const kataKunci = inputCari.value.trim().toLowerCase();
    const kecamatanDipilih = filterKecamatan.value;
    const bentukDipilih = filterBentuk.value;

    const dataHasilFilter = seluruhDataSPAB.filter(function(item) {

        const namaSekolah = String(item.nama_pen ?? '').toLowerCase();

        const cocokNama = namaSekolah.includes(kataKunci);

        const cocokKecamatan =
            !kecamatanDipilih ||
            item.kecamatan === kecamatanDipilih;

        const cocokBentuk =
            !bentukDipilih ||
            item.bentuk_pen === bentukDipilih;

        return cocokNama && cocokKecamatan && cocokBentuk;
    });

    const jumlahMarker = buatMarker(dataHasilFilter);

    statusData.textContent =
        `Menampilkan ${jumlahMarker} dari ${seluruhDataSPAB.length} sekolah`;
}


// ==================================================
// 13. MEMUAT DATA DARI DATABASE
// ==================================================

async function muatDataSPAB() {

    try {

        statusData.textContent = 'Memuat data SPAB...';

        const response = await fetch(
            'api/data_spab.php?t=' + Date.now(),
            {
                cache: 'no-store'
            }
        );

        if (!response.ok) {
            throw new Error('HTTP Error: ' + response.status);
        }

        const result = await response.json();

        if (result.status !== 'success') {
            throw new Error(result.message || 'Data SPAB gagal dimuat.');
        }

        if (!Array.isArray(result.data)) {
            throw new Error('Format data dari API bukan array.');
        }

        seluruhDataSPAB = result.data;

        totalSekolah.textContent =
            result.jumlah_data ?? seluruhDataSPAB.length;

        buatPilihanFilter(seluruhDataSPAB);

        const jumlahMarker = buatMarker(seluruhDataSPAB);

        statusData.textContent =
            `Berhasil memuat ${seluruhDataSPAB.length} data, ${jumlahMarker} titik ditampilkan`;

        console.log('Data SPAB:', seluruhDataSPAB);

        console.log(
            'Contoh koordinat:',
            seluruhDataSPAB.slice(0, 5).map(item => ({
                nama: item.nama_pen,
                longitude: item.x,
                latitude: item.y
            }))
        );

    } catch (error) {

        console.error('Kesalahan memuat data SPAB:', error);

        statusData.textContent = 'Gagal memuat data SPAB';

        alert(
            'Data SPAB gagal ditampilkan. Periksa Console browser.'
        );
    }
}


// ==================================================
// 14. EVENT PENCARIAN
// ==================================================

inputCari.addEventListener('input', terapkanFilter);


// ==================================================
// 15. EVENT FILTER KECAMATAN
// ==================================================

filterKecamatan.addEventListener('change', terapkanFilter);


// ==================================================
// 16. EVENT FILTER BENTUK PENDIDIKAN
// ==================================================

filterBentuk.addEventListener('change', terapkanFilter);


// ==================================================
// 17. RESET FILTER
// ==================================================

tombolReset.addEventListener('click', function() {

    inputCari.value = '';
    filterKecamatan.value = '';
    filterBentuk.value = '';

    terapkanFilter();
});


// ==================================================
// 18. KONTROL LAYER
// ==================================================

const baseMaps = {
    'OpenStreetMap': osm
};

const overlayMaps = {
    'Batas Kecamatan Sleman': batasKecamatan,
    'Persebaran Titik SPAB': layerSPAB
};

L.control.layers(
    baseMaps,
    overlayMaps,
    {
        collapsed: true
    }
).addTo(map);


// ==================================================
// 19. SKALA PETA
// ==================================================

L.control.scale({
    position: 'bottomleft',
    metric: true,
    imperial: false
}).addTo(map);


// ==================================================
// 20. FULLSCREEN
// ==================================================

if (L.Control.Fullscreen) {

    new L.Control.Fullscreen({
        position: 'topleft',
        title: 'Tampilkan layar penuh',
        titleCancel: 'Keluar dari layar penuh'
    }).addTo(map);

} else {
    console.warn('Plugin Fullscreen belum dimuat.');
}


// ==================================================
// 21. LOCATE CONTROL
// ==================================================

if (L.control.locate) {

    L.control.locate({
        position: 'topleft',
        strings: {
            title: 'Tampilkan lokasi saya'
        },
        flyTo: true,
        keepCurrentZoomLevel: false,
        showPopup: true,
        locateOptions: {
            enableHighAccuracy: true
        }
    }).addTo(map);

} else {
    console.warn('Plugin Locate Control belum dimuat.');
}


// ==================================================
// 22. MINIMAP
// ==================================================

if (L.Control.MiniMap) {

    const miniMapLayer = L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            minZoom: 0,
            maxZoom: 19
        }
    );

    new L.Control.MiniMap(
        miniMapLayer,
        {
            position: 'bottomright',
            width: 150,
            height: 110,
            zoomLevelOffset: -5,
            toggleDisplay: true,
            minimized: false
        }
    ).addTo(map);

} else {
    console.warn('Plugin MiniMap belum dimuat.');
}


// ==================================================
// 23. MEMPERBAIKI UKURAN PETA
// ==================================================

window.addEventListener('load', function() {

    setTimeout(function() {
        map.invalidateSize();
    }, 500);

});


// ==================================================
// 24. MEMUAT DATA SPAB
// ==================================================

muatDataSPAB();
