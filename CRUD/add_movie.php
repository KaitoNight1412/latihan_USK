<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Movie</title>
    <link rel="stylesheet" href="../CRUD/add_movie.css">
</head>
<body>
    <main>
        <div class="login-box">
            <h2>Add Movie</h2>

            <form action="../index.php" method="post">
                <label for="">Judul</label>
                <input type="text" name="username" id="" placeholder="Judul Film" required><br>

                <label for="">Genre</label>
                <select name="genre" id="">
                    <option value="#">-- Genre --</option>
                    <option value="action">Action</option>
                    <option value="adventure">Adventure</option>
                    <option value="sci-fi">Sci-Fi</option>
                    <option value="thriller">Thriller</option>
                    <option value="horror">Horror</option>
                    <option value="romance">Romance</option>
                    <option value="documentary">Documentary</option>
                    <option value="fantasy">Fantasy</option>
                    <option value="musical">Musical</option>
                </select>
                <br>

                <label for="">Tahun Produksi</label>
                <input type="number" name="tahun" id="" placeholder="Tahun Produksi"><br>

                <label for="">Durasi</label>
                <input type="number" name="durasi" id="" placeholder="Durasi Film (dalam menit)"><br>

                <label for="">Daftar Aktor</label>
                <input type="text" name="aktor" id="" placeholder="aktor01">
                <input type="text" name="aktor" id="" placeholder="aktor02">
                <input type="text" name="aktor" id="" placeholder="aktor03"><br>

                <label for="">Sinopsis</label>
                <textarea name="sinopsis" id="" rows="4" placeholder="Sinopsis Film"></textarea><br>

                <label for="">Poster</label>
                <input type="file" name="poster" id=""><br>

                <label for="">Rating</label>
                <div class="rating">
                    <input type="radio" name="rating" id="star5" value="5"><label for="star5">★</label>
                    <input type="radio" name="rating" id="star4" value="4"><label for="star4">★</label>
                    <input type="radio" name="rating" id="star3" value="3"><label for="star3">★</label>
                    <input type="radio" name="rating" id="star2" value="2"><label for="star2">★</label>
                    <input type="radio" name="rating" id="star1" value="1"><label for="star1">★</label>
                </div>

                <button type="submit">Add Movie</button>
            </form>
        </div>
    </main>
</body>
</html>