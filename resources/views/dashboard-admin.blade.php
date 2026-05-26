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
    @include('navbar-admin')
    <!-- Dropdown Filters Section -->
    <div class="container mt-5">
        <div class="row mb-4">
            <!-- Select Camp -->
            <div class="col-md-3">
                <div class="form-group">
                    <label for="campFilter">Select Camp</label>
                    <select id="campFilter" class="form-control">
                        <option value="all">All Camps</option>
                        <option value="camp1">Camp 1</option>
                        <option value="camp2">Camp 2</option>
                        <option value="camp3">Camp 3</option>
                    </select>
                </div>
            </div>
            <!-- Select City -->
            <div class="col-md-3">
                <div class="form-group">
                    <label for="cityFilter">Select City</label>
                    <select id="cityFilter" class="form-control">
                        <option value="all">All Cities</option>
                        <option value="city1">City 1</option>
                        <option value="city2">City 2</option>
                        <option value="city3">City 3</option>
                    </select>
                </div>
            </div>
            <!-- Select Type -->
            <div class="col-md-3">
                <div class="form-group">
                    <label for="typeFilter">Select Type</label>
                    <select id="typeFilter" class="form-control">
                        <option value="all">All Types</option>
                        <option value="type1">Type 1</option>
                        <option value="type2">Type 2</option>
                        <option value="type3">Type 3</option>
                    </select>
                </div>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button id="applyFiltersButton" class="btn w-100" style="background-color: #113047; border-color: #113047; color: white;">Apply Filters</button>
            </div>

        </div>


        <!-- First Row (2 Charts) -->
        <!-- Row 1.1 (Key Numbers) -->
        <div class="row">
            <div class="col-md-2 custom-width">
                <div class="card mb-4">
                    <div class="card-header">Jumlah Bencana</div>
                    <div class="card-body">
                        <h3 id="jumlahBencana">25</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-2 custom-width">
                <div class="card mb-4">
                    <div class="card-header">Bencana Aktif</div>
                    <div class="card-body">
                        <h3 id="bencanaAktif">5</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-2 custom-width">
                <div class="card mb-4">
                    <div class="card-header">Pengungsi</div>
                    <div class="card-body">
                        <h3 id="jumlahPengungsi">12,000</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-2 custom-width">
                <div class="card mb-4">
                    <div class="card-header">Jumlah Camp</div>
                    <div class="card-body">
                        <h3 id="jumlahCamp">20</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-2 custom-width">
                <div class="card mb-4">
                    <div class="card-header">Logistik Tersedia</div>
                    <div class="card-body">
                        <h3 id="jumlahPetugas">1,200</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 1.2 (Key Numbers) -->
        <div class="row">
            <div class="col-md-2 custom-width2">
                <div class="card mb-4">
                    <div class="card-header">Pengungsi Baru Hari Ini</div>
                    <div class="card-body">
                        <h3 id="jumlahBencana">25</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-2 custom-width2">
                <div class="card mb-4">
                    <div class="card-header">Jumlah Petugas</div>
                    <div class="card-body">
                        <h3 id="bencanaAktif">5</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-2 custom-width2">
                <div class="card mb-4">
                    <div class="card-header">Petugas Baru Hari Ini</div>
                    <div class="card-body">
                        <h3 id="jumlahPengungsi">12,000</h3>
                    </div>
                </div>
            </div>
            <div class="col-md-2 custom-width2">
                <div class="card mb-4">
                    <div class="card-header">Petugas Perlu Verifikasi</div>
                    <div class="card-body">
                        <h3 id="jumlahCamp">20</h3>
                    </div>
                </div>
            </div>
        </div>


        <!-- Row 2 (Charts) -->
        <div class="row">
            <!-- Jumlah Pengungsi/Hari (Line Chart) -->
            <div class="col-md-5">
                <div class="card mb-4">
                    <div class="card-header">Jumlah Pengungsi/Hari</div>
                    <div class="card-body">
                        <canvas id="pengungsiHariChart" height="200"></canvas>
                    </div>
                </div>
            </div>

            <!-- Persentase Pengungsi Menurut Jenis Kelamin (Pie Chart) -->
            <div class="col-md-3">
                <div class="card mb-4" >
                    <div class="card-header">Pengungsi Menurut Jenis Kelamin</div>
                    <div class="card-body">
                        <canvas id="pengungsiGenderChart" height="245"></canvas>
                    </div>
                </div>
            </div>

            <!-- Persentase Pengungsi Menurut Kelompok Usia (Bar Chart) -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">Jumlah Pengungsi Menurut Kelompok Usia</div>
                    <div class="card-body">
                        <canvas id="pengungsiUsiaChart" height="235"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 3 (Charts) -->
        <div class="row">
            <!-- 5 Daerah Dengan Pengungsi Terbanyak (Bar Chart) -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">5 Daerah Dengan Pengungsi Terbanyak</div>
                    <div class="card-body">
                        <canvas id="daerahPengungsiChart" height="300"></canvas>
                    </div>
                </div>
            </div>

            <!-- Jumlah Camp Dengan Pengungsi Terbanyak (Bar Chart) -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">Jumlah Camp Dengan Pengungsi Terbanyak</div>
                    <div class="card-body">
                        <canvas id="campPengungsiChart" height="300"></canvas>
                    </div>
                </div>
            </div>

            <!-- Persentase Pengungsi Menurut Kondisi Kesehatan (Pie Chart) -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">Persentase Pengungsi Menurut Kondisi Kesehatan</div>
                    <div class="card-body">
                        <canvas id="pengungsiKesehatanChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <!-- Row 4 (Charts) -->
        <div class="row">
            <!-- 5 Daerah Dengan Pengungsi Terbanyak (Bar Chart) -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">Jumlah Petugas per Role</div>
                    <div class="card-body">
                        <canvas id="petugasRoleFullChart" height="300"></canvas>
                    </div>
                </div>
            </div>

            <!-- Jumlah Camp Dengan Pengungsi Terbanyak (Bar Chart) -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">Jumlah Logistik Terpakai per Hari</div>
                    <div class="card-body">
                        <canvas id="LogistikHariFullChart" height="300"></canvas>
                    </div>
                </div>
            </div>

            <!-- Persentase Pengungsi Menurut Kondisi Kesehatan (Pie Chart) -->
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header">Persentase Kepenuhan Camp</div>
                    <div class="card-body">
                        <canvas id="kepenuhanCampFullChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
        <!-- Row 5 (Charts) -->
        <div class="row">
            <!-- 5 Daerah Dengan Pengungsi Terbanyak (Bar Chart) -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">Jumlah Logistik</div>
                    <div class="card-body">
                        <canvas id="LogistikFullChart" height="150"></canvas>
                    </div>
                </div>
            </div>

            <!-- Jumlah Camp Dengan Pengungsi Terbanyak (Bar Chart) -->
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">Logistik Dibutuhkan</div>
                    <div class="card-body">
                        <canvas id="LogistikReqFullChart" height="150"></canvas>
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
    const pengungsiHariCtx = document.getElementById('pengungsiHariChart').getContext('2d');
    const pengungsiHariChart = new Chart(pengungsiHariCtx, {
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
    const pengungsiGenderCtx = document.getElementById('pengungsiGenderChart').getContext('2d');
    const pengungsiGenderChart = new Chart(pengungsiGenderCtx, {
        type: 'pie',
        data: {
            labels: ['Male', 'Female'],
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
    const pengungsiUsiaCtx = document.getElementById('pengungsiUsiaChart').getContext('2d');
    const pengungsiUsiaChart = new Chart(pengungsiUsiaCtx, {
        type: 'bar',
        data: {
            labels: ['0-17', '18-30', '31-50', '51+'],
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
    const daerahPengungsiCtx = document.getElementById('daerahPengungsiChart').getContext('2d');
    const daerahPengungsiChart = new Chart(daerahPengungsiCtx, {
        type: 'bar',
        data: {
            labels: ['Region 1', 'Region 2', 'Region 3', 'Region 4', 'Region 5'],
            datasets: [{
                label: 'Jumlah Pengungsi',
                data: [1200, 1100, 900, 850, 800],
                backgroundColor: [
                    colorPalette.sequential.red.medium,   // Region 1
                    colorPalette.sequential.blue.medium,  // Region 2
                    colorPalette.sequential.yellow.medium, // Region 3
                    colorPalette.sequential.blue.dark,    // Region 4
                    colorPalette.sequential.red.dark      // Region 5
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

    // Sample Data for Bar Chart (Jumlah Camp Dengan Pengungsi Terbanyak)
    const campPengungsiCtx = document.getElementById('campPengungsiChart').getContext('2d');
    const campPengungsiChart = new Chart(campPengungsiCtx, {
        type: 'bar',
        data: {
            labels: ['Camp 1', 'Camp 2', 'Camp 3', 'Camp 4', 'Camp 5'],
            datasets: [{
                label: 'Jumlah Pengungsi',
                data: [600, 500, 450, 400, 350],
                backgroundColor: [
                    colorPalette.sequential.red.medium,   // Camp 1
                    colorPalette.sequential.blue.medium,  // Camp 2
                    colorPalette.sequential.yellow.medium, // Camp 3
                    colorPalette.sequential.blue.dark,    // Camp 4
                    colorPalette.sequential.red.dark      // Camp 5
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
    const pengungsiKesehatanCtx = document.getElementById('pengungsiKesehatanChart').getContext('2d');
    const pengungsiKesehatanChart = new Chart(pengungsiKesehatanCtx, {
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

    const petugasRoleFullCtx = document.getElementById('petugasRoleFullChart').getContext('2d');
    const petugasRoleFullChart = new Chart(petugasRoleFullCtx, {
        type: 'bar',
        data: {
            labels: ['Kesehatan', 'Logistik', 'Admin', 'Keamanan', 'Konsumsi'],
            datasets: [{
                label: 'Jumlah Pengungsi',
                data: [1200, 1100, 900, 850, 800],
                backgroundColor: [
                    colorPalette.sequential.red.medium,   // Region 1
                    colorPalette.sequential.blue.medium,  // Region 2
                    colorPalette.sequential.yellow.medium, // Region 3
                    colorPalette.sequential.blue.dark,    // Region 4
                    colorPalette.sequential.red.dark      // Region 5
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

    // Sample Data for Pie Chart (Persentase Pengungsi Menurut Jenis Kelamin)
    const kepenuhanCampFullCtx = document.getElementById('kepenuhanCampFullChart').getContext('2d');
    const kepenuhanCampFullChart = new Chart(kepenuhanCampFullCtx, {
        type: 'pie',
        data: {
            labels: ['Terisi', 'Tersedia'],
            datasets: [{
                data: [80, 20],
                backgroundColor: [colorPalette.sequential.blue.medium, colorPalette.sequential.red.medium] // Blue for Male, Red for Female
            }]
        },
        options: {
        maintainAspectRatio: false // Disable aspect ratio maintenance
        }
    });

    const LogistikHariFullCtx = document.getElementById('LogistikHariFullChart').getContext('2d');
    const LogistikHariFullChart = new Chart(LogistikHariFullCtx, {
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

    const LogistikFullCtx = document.getElementById('LogistikFullChart').getContext('2d');
    const LogistikFullChart = new Chart(LogistikFullCtx, {
        type: 'bar',
        data: {
            labels: ['Susu', 'Ayam', 'Roti', 'Beras', 'Gula'],
            datasets: [{
                label: 'Jumlah Pengungsi',
                data: [1200, 1100, 900, 850, 800],
                backgroundColor: [
                    colorPalette.sequential.red.medium,   // Region 1
                    colorPalette.sequential.blue.medium,  // Region 2
                    colorPalette.sequential.yellow.medium, // Region 3
                    colorPalette.sequential.blue.dark,    // Region 4
                    colorPalette.sequential.red.dark      // Region 5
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

    const LogistikReqFullCtx = document.getElementById('LogistikReqFullChart').getContext('2d');
    const LogistikReqFullChart = new Chart(LogistikReqFullCtx, {
        type: 'bar',
        data: {
            labels: ['Susu', 'Telur', 'Ayam', 'Beras', 'Gula'],
            datasets: [{
                label: 'Jumlah Pengungsi',
                data: [1200, 1100, 900, 850, 800],
                backgroundColor: [
                    colorPalette.sequential.red.medium,   // Region 1
                    colorPalette.sequential.blue.medium,  // Region 2
                    colorPalette.sequential.yellow.medium, // Region 3
                    colorPalette.sequential.blue.dark,    // Region 4
                    colorPalette.sequential.red.dark      // Region 5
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
        width: 20% !important;
    }
    .custom-width2 {
        width: 25% !important;
    }

</style>