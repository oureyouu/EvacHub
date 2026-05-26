<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Masyarakat View</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>

<body>
@include('navbar-petugas')

    <!-- Dropdown Filters Section -->
    <div class="container mt-5">
        <!-- <div class="row mb-4 justify-content-end">
            <div class="col-md-3 d-flex align-items-end">
                <button id="editpengungsibutton" class="btn w-100" style="background-color: #113047; border-color: #113047; color: white;">Edit Pengungsi</button>
            </div>
        </div> -->
        <!-- First Row (2 Charts) -->
        <!-- Row 1 (Key Numbers) -->
        <div class="row">
            <div class="col-md-2 custom-width">
                <div class="card mb-4">
                    <div class="card-header">Status Bencana</div>
                    <div class="card-body">
                        <h3 id="bencanaAktif">Aktif</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-2 custom-width">
                <div class="card mb-4">
                    <div class="card-header">Pengungsi di Camp</div>
                    <div class="card-body">
                        <h3 id="jumlahPengungsi">12,000</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-2 custom-width">
                <div class="card mb-4">
                    <div class="card-header">Kapasitas Camp</div>
                    <div class="card-body">
                        <h3 id="jumlahCamp">20,000</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-2 custom-width">
                <div class="card mb-4">
                    <div class="card-header">Petugas di Camp</div>
                    <div class="card-body">
                        <h3 id="jumlahPetugas">40</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 2 (Charts) -->
        <div class="row">
            <!-- Jumlah Pengungsi/Hari (Line Chart) -->
            <div class="col-md-5">
                <div class="card mb-4">
                    <div class="card-header">Jumlah Pengungsi per Hari di Camp</div>
                    <div class="card-body">
                        <canvas id="pengungsiHariCampChart" height="180"></canvas>
                    </div>
                </div>
            </div>

            <!-- Persentase Pengungsi Kepenuhan Camp(Pie Chart) -->
            <div class="col-md-3">
                <div class="card mb-4" >
                    <div class="card-header">% Kepenuhan Camp</div>
                    <div class="card-body">
                        <canvas id="persentaseKepenuhanChart" height="245"></canvas>
                    </div>
                </div>
            </div>

            <!-- Jumlah Petugas Per Role (Bar Chart) -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">Jumlah Petugas per Role di Camp</div>
                    <div class="card-body">
                        <canvas id="petugasRoleChart" height="234"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 3 (Charts) -->
        <div class="row">
            <!-- Kelompok Usia (Bar Chart) -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">Pengungsi Menurut Kelompok Usia</div>
                    <div class="card-body">
                        <canvas id="kelompokusiaCampChart" height="300"></canvas>
                    </div>
                </div>
            </div>

            <!-- Jenis Kelamin (Pie Chart) -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">Pengungsi Berdasarkan Jenis Kelamin</div>
                    <div class="card-body">
                        <canvas id="JenisKelaminCampChart" height="300"></canvas>
                    </div>
                </div>
            </div>

            <!-- Persentase Pengungsi Menurut Kondisi Kesehatan (Pie Chart) -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">Pengungsi Camp Menurut Kondisi Kesehatan</div>
                    <div class="card-body">
                        <canvas id="pengungsiKesehatanCampChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <!-- Row 4 (Charts) -->
        <div class="row">
            <!-- Kelompok Usia (Bar Chart) -->
            <div class="col-md-8">
                <div class="card mb-4">
                    <div class="card-header">Jumlah Logistik di Camp</div>
                    <div class="card-body">
                        <canvas id="jumlahLogistikCampChart" height="135"></canvas>
                    </div>
                </div>
            </div>

            <!-- Jenis Kelamin (Pie Chart) -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">Penggunaan Logistik di Camp</div>
                    <div class="card-body">
                        <canvas id="penggunaanLogistikCampChart" height="300"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
    // Define the custom color palette with softer colors
    const colorPalette = {
        // Categorical Palette (Kualitatif)
        disasterCategories: {
            earthquake: '#A99BBE',   // Softer Purple
            flood: '#6BAED6',        // Softer Light Blue
            forestFire: '#EFA8A8',   // Softer Light Red
            tsunami: '#4B9CCB',      // Softer Blue
            volcano: '#FCA6A0',      // Softer Red
            drought: '#F8D8B6'       // Softer Light Yellow
        },
        // Sequential Palette (Berurutan)
        sequential: {
            blue: {
                light: '#C8E1E7',
                medium: '#6BAED6',
                dark: '#4B9CCB'
            },
            red: {
                light: '#F4B8B4',
                medium: '#FFA5A0',
                dark: '#EFA8A8'
            },
            yellow: {
                light: '#FFF2D5',
                medium: '#F8D8B6',
                dark: '#E9C46A'
            }
        },
        // Diverging Palette (Menyebar)
        diverging: {
            greenToRed: {
                greenLight: '#B7E4D8',
                greenMedium: '#A8D8D1',
                neutral: '#F8D8B6',
                redMedium: '#FCA6A0',
                redDark: '#EFA8A8'
            },
            blueToOrange: {
                blueLight: '#C8E1E7',
                blueMedium: '#6BAED6',
                neutral: '#F8D8B6',
                orangeMedium: '#FCA6A0',
                orangeDark: '#F6A06A'
            }
        }
    };

    // Disaster Overview (Line Chart)
    const pengungsiHariCampCtx = document.getElementById('pengungsiHariCampChart').getContext('2d');
    const pengungsiHariCampChart = new Chart(pengungsiHariCampCtx, {
        type: 'line',
        data: {
            labels: ['Day 1', 'Day 2', 'Day 3', 'Day 4', 'Day 5'],
            datasets: [{
                label: 'Jumlah Pengungsi',
                data: [300, 450, 500, 650, 600],
                borderColor: colorPalette.sequential.red.medium,  // Using softer red from sequential palette
                backgroundColor: colorPalette.sequential.red.light, // Lighter red for background
                fill: true,
                tension: 0.1
            }]
        }
    });

    // Sample Data for Pie Chart (Persentase Pengungsi Menurut Jenis Kelamin)
    const persentaseKepenuhanCtx = document.getElementById('persentaseKepenuhanChart').getContext('2d');
    const persentaseKepenuhanChart = new Chart(persentaseKepenuhanCtx, {
        type: 'pie',
        data: {
            labels: ['Terisi', 'Kosong'],
            datasets: [{
                data: [60, 40],
                backgroundColor: [colorPalette.sequential.blue.medium, colorPalette.sequential.red.medium] // Blue for Male, Red for Female
            }]
        },
        options: {
        maintainAspectRatio: false // Disable aspect ratio maintenance
        }
    });

    // Sample Data for Bar Chart (Persentase Pengungsi Menurut Kelompok Usia)
    const petugasRoleCtx = document.getElementById('petugasRoleChart').getContext('2d');
    const petugasRoleChart = new Chart(petugasRoleCtx, {
        type: 'bar',
        data: {
            labels: ['Kesehatan', 'Logistik', 'Admin', 'Konsumsi'],
            datasets: [{
                label: 'Age Groups',
                data: [30, 35, 20, 15],
                backgroundColor: [
                    colorPalette.sequential.blue.medium,  // 0-17
                    colorPalette.sequential.yellow.medium, // 18-30
                    colorPalette.sequential.red.medium,    // 31-50
                    colorPalette.sequential.blue.dark      // 51+
                ]
            }]
        },
        options: {  // <--- Add options property here
            plugins: {
                legend: {
                    display: false // This will hide the legend
                }
            }
        }
    });


    // Sample Data for Bar Chart (5 Daerah Dengan Pengungsi Terbanyak)
    const kelompokusiaCampCtx = document.getElementById('kelompokusiaCampChart').getContext('2d');
    const kelompokusiaCampChart = new Chart(kelompokusiaCampCtx, {
        type: 'bar',
        data: {
            labels: ['0-18', '18-40', '40-60', '60+'],
            datasets: [{
                label: 'Jumlah Pengungsi',
                data: [1200, 1100, 900, 850],
                backgroundColor: [
                    colorPalette.sequential.red.medium,   // Region 1
                    colorPalette.sequential.blue.medium,  // Region 2
                    colorPalette.sequential.yellow.medium, // Region 3
                    colorPalette.sequential.blue.dark    // Region 4
                ]
            }]
        },
        options: {  // <--- Add options property here
            plugins: {
                legend: {
                    display: false // This will hide the legend
                }
            }
        }
    });

    // Sample Data for Pie Chart (Persentase Pengungsi Menurut Kondisi Kesehatan)
    const pengungsiKesehatanCampCtx = document.getElementById('pengungsiKesehatanCampChart').getContext('2d');
    const pengungsiKesehatanCampChart = new Chart(pengungsiKesehatanCampCtx, {
        type: 'pie',
        data: {
            labels: ['Healthy', 'Minor Injury', 'Severe Injury', 'Critical Condition'],
            datasets: [{
                data: [70, 20, 8, 2],
                backgroundColor: [
                    colorPalette.sequential.blue.medium,    // Healthy
                    colorPalette.sequential.yellow.medium,  // Minor Injury
                    colorPalette.sequential.red.medium,     // Severe Injury
                    colorPalette.sequential.blue.dark       // Critical Condition
                ]
            }]
        }
    });
    // Sample Data for Pie Chart (Persentase Pengungsi Menurut Kondisi Kesehatan)
    const JenisKelaminCampCtx = document.getElementById('JenisKelaminCampChart').getContext('2d');
    const JenisKelaminCampChart = new Chart(JenisKelaminCampCtx, {
        type: 'pie',
        data: {
            labels: ['Male','Female'],
            datasets: [{
                data: [70, 20],
                backgroundColor: [
                    colorPalette.sequential.blue.medium,    // Healthy
                    colorPalette.sequential.yellow.medium
                ]
            }]
        }
    });

    // Sample Data for Bar Chart (Logistik Camp)
    const jumlahLogistikCampCtx = document.getElementById('jumlahLogistikCampChart').getContext('2d');
    const jumlahLogistikCampChart = new Chart(jumlahLogistikCampCtx, {
        type: 'bar',
        data: {
            labels: ['Susu', 'Air', 'Beras', 'Minyak','Teh','Ayam'],
            datasets: [{
                label: 'Jumlah Pengungsi',
                data: [1200, 1100, 900, 850,200,1000],
                backgroundColor: [
                    colorPalette.sequential.red.medium,   // Region 1
                    colorPalette.sequential.blue.medium,  // Region 2
                    colorPalette.sequential.yellow.medium, // Region 3
                    colorPalette.sequential.blue.dark,    // Region 4
                    colorPalette.sequential.yellow.dark, // Region 5
                    colorPalette.sequential.red.dark    // Region 6
                ]
            }]
        },
        options: {  // <--- Add options property here
            plugins: {
                legend: {
                    display: false // This will hide the legend
                }
            }
        }
    });
    // Penggunaan Logistik (Line Chart)
    const penggunaanLogistikCampCtx = document.getElementById('penggunaanLogistikCampChart').getContext('2d');
    const penggunaanLogistikCampChart = new Chart(penggunaanLogistikCampCtx, {
        type: 'line',
        data: {
            labels: ['Day 1', 'Day 2', 'Day 3', 'Day 4', 'Day 5'],
            datasets: [{
                label: 'Jumlah Pengungsi',
                data: [300, 450, 500, 650, 600],
                borderColor: colorPalette.sequential.red.medium,  // Using softer red from sequential palette
                backgroundColor: colorPalette.sequential.red.light, // Lighter red for background
                fill: true,
                tension: 0.1
            }]
        }
    });
</script>


</body>
</html>


<style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@100..900&display=swap');

    *{
        box-sizing: border-box;
        margin: 0;
        padding: 0;
        border: none;
        outline: none;
    }

    html, body {
        background: #feeed4;
        background-size: cover;
        background-attachment: fixed;
        background-repeat: no-repeat;
        background-position: center;
        font-family: Montserrat, sans-serif;
    }

    a {
        color: white;
        font-weight: 600;
        font-size: 18px;
        text-decoration: none;
    }

    header{
        background: #063048;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 9%;
    }

    .logo {
        font-size: 25px;
        color: #c0131e;
        font-weight: 600;
        transition: 0.3s;
    }

    .logo:hover{
        text-shadow: 0 0 25px white;
        transform: scale(1.1);
    }

    span{
        color: #feeed4;
    }

    .navbar{
        list-style: none;
    }

    .navbar li{
        display: inline-block;
        padding: 0px 20px;
    }

    .navbar li a{
        transition: all 0.3s ease;
    }

    .navbar li a:hover{
        color: #c0131e;
    }

    button {
        padding: 9px 25px;
        background-color: #c0131e;
        border: none;
        border-radius: 50px;
        cursor: pointer;
        color: white;
        transition: all 0.3s ease;
        font-weight: 600;
        font-size: 18px;
    }

    button:hover {
        background: #770202;
    }

    .container {
        margin-top: 80px;
    }

    /* Ensures that the rows use flexbox */
    .row {
        display: flex;
        flex-wrap: wrap;
        margin-bottom: 1rem;
    }

    /* Makes sure that cards within the row have the same height */
    .row > .col-md-6 {
        display: flex;
        flex: 1 1 50%;
        padding: 0.5rem;
    }

    .card {
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        border-radius: 12px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        width: 100%;
        overflow: hidden; /* Ensures content does not overflow, preserving the rounded corners */
    }

    .card-body {
        padding: 20px;
        flex: 1;
        border-bottom-left-radius: 12px; /* Match the card's border radius */
        border-bottom-right-radius: 12px; /* Match the card's border radius */
    }

    .card-header {
        font-size: 18px;
        font-weight: 600;
        background-color: #063048;
        color: white;
        padding: 15px;
        border-top-left-radius: 12px; /* Match the card's border radius */
        border-top-right-radius: 12px; /* Match the card's border radius */
    }
    
    .custom-width {
        width: 25% !important;
    }

</style>