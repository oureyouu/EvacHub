@include('navbar-admin')

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>
<body>

    <div id="navbar-placeholder"></div>

    <div class="container">
        <h4 class="section-title">Profil</h4>
        <div class="card">
            <div class="settings-layout">
                <div class="settings-content">
                    <div class="tab-content">
                        <div id="account-general" class="tab-pane active">
                            <hr>

                            <!-- Menampilkan ID User -->
                            <div class="form-group">
                                <label>ID Petugas</label>
                                <input disabled type="text" class="form-control" value="{{ $user->id_user }}">
                            </div>

                            <!-- Menampilkan Nama -->
                            <div class="form-group">
                                <label>Nama Petugas</label>
                                <input disabled type="text" class="form-control" value="{{ $user->nama_user }}">
                            </div>

                            <!-- Menampilkan NIK -->
                            <div class="form-group">
                                <label>NIK</label>
                                <input disabled type="text" class="form-control" value="{{ $user->nik_user }}">
                            </div>

                            <!-- Menampilkan Tanggal Lahir -->
                            <div class="form-group">
                                <label>Tanggal Lahir</label>
                                <input disabled type="date" class="form-control" value="{{ $user->tanggal_lahir_user }}">
                            </div>

                            <!-- Menampilkan Jenis Kelamin -->
                            <div class="form-group">
                                <label>Jenis Kelamin</label>
                                <input disabled type="text" class="form-control" value="{{ $user->jenis_kelamin_user }}">
                            </div>

                            <!-- Menampilkan Email -->
                            <div class="form-group">
                                <label>E-mail</label>
                                <input disabled type="email" class="form-control" value="{{ $user->email_user }}">
                            </div>

                            <!-- Menampilkan Nomor Telepon -->
                            <div class="form-group">
                                <label>Telepon</label>
                                <input disabled type="tel" class="form-control" value="{{ $user->nomortelepon_user }}">
                            </div>

                            <!-- Menampilkan Alamat -->
                            <div class="form-group">
                                <label>Alamat</label>
                                <input disabled type="text" class="form-control" value="{{ $user->alamat_user }}">
                            </div>

                            <!-- Menampilkan Camp -->
                            <div class="form-group">
                                <label>Camp</label>
                                <input disabled type="text" class="form-control" value="{{ $user->camp_id_camp }}">
                            </div>


                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="form-actions">
            <a href="{{ $redirect }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>

        <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

        <script>
            // Menggunakan jQuery untuk memuat file navbar
            $("#navbar-placeholder").load("navbar.blade.php", function(response, status, xhr) {
                if (status == "error") {
                    console.log("Error loading file: " + xhr.status + " " + xhr.statusText);
                }
            });


            document.addEventListener('DOMContentLoaded', function() {
            const links = document.querySelectorAll('.settings-link');
            const tabPanes = document.querySelectorAll('.tab-pane');

            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();

                    // Remove active class from all links and tab panes
                    links.forEach(l => l.classList.remove('active'));
                    tabPanes.forEach(pane => pane.classList.remove('active'));

                    // Add active class to clicked link
                    this.classList.add('active');

                    // Show corresponding tab pane
                    const targetId = this.getAttribute('href').substring(1);
                    document.getElementById(targetId).classList.add('active');
                });
            });
        });
        </script>
</body>
</html>

<style>
    @import url('https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap');

    * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            border: none;
            outline: none;
        }

        body, html {
            min-width: 100vh;
            padding: 0px;
            background: #feeed4;
            font-family: 'Montserrat', sans-serif;
            color: black;
        }

        header {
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
            cursor: pointer;
            transition: 0.3s;
        }

        .logo:hover {
            text-shadow: 0 0 25px white;
            transform: scale(1.1);
        }

        span {
            color: #feeed4;
        }

        .navbar {
            list-style: none;
        }

        .navbar li {
            display: inline-block;
            padding: 0 20px;
        }

        .navbar li a {
            font-weight: 600;
            color: white;
            font-size: 18px;
            text-decoration: none;
            transition: color 0.3s ease; 
        }

        .navbar li a:hover, 
        .navbar li a:focus, 
        .navbar li a:active {
            color: #c0131e;
            background-color: transparent;
        }

        button {
            padding: 9px 25px;
            background-color: #c0131e;
            border: none;
            border-radius: 50px;
            color: white;
            cursor: pointer;
            font-size: 18px;
            font-weight: bold;
            transition: 0.3s;
        }

        button:hover {
            background-color: #770202;
        }

        .navbar li {
            position: relative;
        }

        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #063048;
            min-width: 200px;
            box-shadow: 0px 8px 16px 0px rgba(0,0,0,0.2);
            z-index: 1;
            border-radius: 5px;
        }

        .navbar li:hover .dropdown-content {
            display: block;
        }

        .dropdown-content a {
            color: white;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }

        .dropdown-content a:hover,
        .dropdown-content a:focus,
        .dropdown-content a:active {
            background-color: #c0131e; 
            color: white; 
        }

        .table-wrapper {
            min-width: 100%;
            margin: 0 auto;
            max-width: 2000px;
            padding-top: 10px;
            padding-left: 50px;
        }

.container {
    max-width: 1140px;
    margin: 2rem auto;
    padding: 0 15px;
}

.section-title {
    color: #063048;
    font-size:25px;
    font-weight: bold;
    margin-bottom: 1.8rem;
}

.card {
    background: #fff;
    border-radius: 5px;
    box-shadow: 0 1px 4px rgba(24, 28, 33, 0.012);
    overflow: hidden;
}

.settings-layout {
    display: flex;
}


.settings-content {
    width: 100%;
    padding: 1rem;
}

.settings-links {
    display: flex;
    flex-direction: column;
}

.settings-link {
    padding: 0.85rem 1.5rem;
    color: #4E5155;
    text-decoration: none;
    transition: 0.3s;
}

.settings-link.active {
    color: #c0131e;
    font-weight: bold;
    background: rgba(24, 28, 33, 0.03);
}


.form-group {
    margin-bottom: 1rem;
}

.form-control {
    width: 100%;
    padding: 0.375rem 0.75rem;
    font-size: 1rem;
    line-height: 1.5;
    color: #495057;
    background-color: #fff;
    border: 1px solid #ced4da;
    border-radius: 0.25rem;
    transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.form-actions {
    text-align: right;
    margin-top: 1rem;
}

.btn-back {
    cursor: pointer;
    background-color: #063048; /* Warna background untuk tombol "Lihat Profil" */
    color: white;
    border-radius: 15px;
    padding: 7px 17px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s ease-in-out;
}

.btn-back:hover {
    color: white;
    text-decoration: none;
    opacity: 0.6; /* Optional: Add a hover effect */
    transform: scale(1.05); /* Optional: Add a slight scale effect on hover */
}


.account-settings-fileinput {
    position: absolute;
    visibility: hidden;
    width: 1px;
    height: 1px;
    opacity: 0;
}

/* Responsive design */
@media (max-width: 768px) {
    .settings-layout {
        flex-direction: column;
    }

    .settings-sidebar,
    .settings-content {
        width: 100%;
    }

    .settings-sidebar {
        border-right: none;
        border-bottom: 1px solid rgba(24, 28, 33, 0.03);
    }
}

.tab-pane {
    display: none;
}

.tab-pane.active {
    display: block;
}
</style>