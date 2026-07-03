<?php include 'includes/header.php'; ?>

<main>
    <section>
        <h2>Lokasi Cabang Kami</h2>
        <div class="map-container">
            <h3>Cucian Motor Migura</h3>
            <iframe
                width="100%"
                height="450"
                style="border:0;"
                loading="lazy"
                allowfullscreen
                referrerpolicy="no-referrer-when-downgrade"
                src="https://www.google.com/maps/embed/v1/place?key=YOUR_API_KEY&q=latitude,longitude&zoom=15&center=latitude,longitude"
                data-location="migura">
            </iframe>
            <p><strong>Alamat:</strong> Jl. Melati Indah, Pekanbaru</p>
        </div>

        <div class="map-container">
            <h3>Cucian Motor Migura 2</h3>
            <iframe
                width="100%"
                height="450"
                style="border:0;"
                loading="lazy"
                allowfullscreen
                referrerpolicy="no-referrer-when-downgrade"
                src="https://maps.app.goo.gl/avf1uBDrHW7wte5i9"
                data-location="migura2">
            </iframe>
            <p><strong>Alamat:</strong> Jl. Swakarya, sebelah GG Seni, Pekanbaru</p>
        </div>

        <p class="map-note">Untuk mendapatkan petunjuk arah, klik "Lihat Peta Lebih Besar" pada peta di atas.</p>
    </section>
</main>

<?php include 'includes/footer.php'; ?>