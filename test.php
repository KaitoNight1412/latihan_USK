<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Film</title>
    <link rel="stylesheet" href="css/index.css">
</head>
<body>
    <main>
        <h1>Daftar Film</h1>

        <div class="main-box">
            <!-- <div class="menu">
                <a href="index.php?status=all">Semua</a>
                <a href="index.php?status=upcoming">Upcoming</a>
                <a href="index.php?status=now playing">Now Playing</a>
            </div> -->
            
            <div class="film-container">
                
                <div class="film-card">
                    <div class="film-poster">
                        <img src="<?= $row['poster'] ?>" alt="<?= $row['nama_film'] ?>">
                    </div>
                    <div class="film-info">
                        <h2><?= $row['nama_film'] ?></h2>
                        <p><b>Genre:</b> <?= $row['genre'] ?></p>
                        <p><b>Sutradara:</b> <?= $row['sutradara'] ?></p>
                        <p><b>Durasi:</b> <?= $row['durasi'] ?> menit</p>
                        <p class="sinopsis" id="sinopsis-<?= $row['id_film'] ?>">
                            <b>Sinopsis:</b> <?= nl2br($row['sinopsis']) ?>
                        </p>
                        <span class="toggle-btn" onclick="toggleSinopsis(<?= $row['id_film'] ?>)">Lihat Selengkapnya</span><br>

                        <span class="status <?= $row['status']=='upcoming' ? 'upcoming':'now-playing' ?>">
                            <?= ucfirst($row['status']) ?>
                        </span>
                    </div>

                    <div class="crud">
                        <a href="edit-img.php?id_film=<?= $row['id_film'] ?>" class="btn-edit">Edit</a>
                        <a href="hapus.php?id_film=<?= $row['id_film'] ?>" class="btn-hapus" 
                        onclick="return confirm('Yakin mau hapus film ini?')">Hapus</a>
                    </div>
                </div>
                
            </div>
        </div>
    </main>

    <footer>
        <div class="footer-center">
            <div class="copyright">
                &copy; <?= date('Y') ?> Badan Terbitan Film INt. All right reserved.
            </div>
        </div>
    </footer>
    
    <script>
        function toggleSinopsis(id) {
            const sinopsis = document.getElementById("sinopsis-" + id);
            const btn = sinopsis.nextElementSibling;

            if (sinopsis.classList.contains("expanded")) {
                sinopsis.classList.remove("expanded");
                btn.textContent = "Lihat Selengkapnya";
            } else {
                sinopsis.classList.add("expanded");
                btn.textContent = "Sembunyikan";
            }
        }
    </script>

</body>
</html>
