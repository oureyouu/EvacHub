<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Masyarakat View</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>
    @include('navbar-masyarakat')

    <div class="berita-container mt-4">
        <h4 class="title">Berita 1</h4>
        <span class="detail-berita">Gempa bumi|Sabtu, 21 September 2024, 17.49 WIB</span>
        <img src="images\gempa.jpeg" alt="Berita 1">
        <p>
        <span class="tempat">Jakarta</span> - Badan Penanggulangan Bencana Daerah (BPBD) DKI Jakarta akan menggelar simulasi gempa megathrust Selat Sunda, 
        bulan depan. Kepala Satuan Pelayanan (Kasatpel) Pengolahan Data dan Informasi Kebencanaan BPBD DKI Jakarta Michael Sitanggang mengatakan simulasi itu digelar di kantor walikota di lima wilayah kota administrasi di Jakarta.
        "Baru saja hari ini kami menggelar rapat persiapan pelaksanaan simulasi gempa bumi yang rencananyaakan dilakukan pada minggu ke-1 dan 2 Oktober 2024 di seluruh kantor walikota di lima wilayah," kata Michael saat dihubungi, Jumat (20/9/2024).
        </p><br>
        <p>
        Sebelum pelaksanaan simulasi, Michael mengatakan nantinya akan dilakukan pre-assesment untuk melihat kesiapan sarana dan prasarana gedung. 
        Selain itu, BPBD DKI Jakarta juga melakukan edukasi mengenai kesiapsiagaan menghadapi gempa bagi para pegawai di lingkungan walikota.
        </p><br>
    </div>

<style>

    a {
        color: white;
        font-family: Montserrat;
        font-weight: 600;
        font-size: 18px;
        text-decoration: none;
    }

    .detail-berita {
        font-family: "Montserrat", sans-serif;
        font-size: 0.75rem;
        color: #fff;
        max-width: 900px; /* Agar teks tidak terlalu lebar */
        line-height: 1.6;
        text-align: justify;
        margin-bottom: 10px;
    }

    .berita-container {
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        background-color: rgba(0, 0, 0, 0.5); /* Background gelap semi-transparan */
        padding: 20px;
        border-radius: 10px;
        max-width: 1100px; /* Batas maksimal lebar */
        padding: 10px; /* Untuk memusatkan container jika lebih kecil dari 1000px */
        margin: 50px auto 50px auto;

    }

    .berita-container img {
        border-radius: 3%;
        width: 800px;
        height: 300px;
        object-fit: cover;
        margin-bottom: 20px;
    }

    .berita-container h4 {
        font-family: "Montserrat", sans-serif;
        font-size: 2.5rem;
        color: #fff;
        margin-bottom: 10px;
        margin-top: 20px;
    }

    .berita-container p {
        font-family: "Montserrat", sans-serif;
        font-size: 1rem;
        color: #fff;
        max-width: 900px; /* Agar teks tidak terlalu lebar */
        line-height: 1.6;
        text-align: justify;
    }

    .tempat {
        color: #fff;
        font-family: Montserrat;
        font-weight: bold;
        margin: 1rem;
    }

</style>