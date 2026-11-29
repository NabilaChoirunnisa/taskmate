
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskMate - Manajemen Tugas</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <header>
        <h1>TaskMate</h1>
        <p>Kelola tugas dan aktivitasmu dengan mudah.</p>
    </header>

    <main>
        <section class="task-form">
            <h2>Tambah Tugas Baru</h2>

            <form id="taskForm">
                <input type="text" id="title"
                    placeholder="Judul tugas" required>

                <textarea id="description"
                    placeholder="Deskripsi tugas"></textarea>

                <input type="text" id="category"
                    placeholder="Kategori">

                <select id="priority">
                    <option value="Rendah">Rendah</option>
                    <option value="Sedang" selected>Sedang</option>
                    <option value="Tinggi">Tinggi</option>
                </select>

                <input type="date" id="deadline">

                <button type="submit">Tambah Tugas</button>
            </form>
        </section>

        <section class="task-list">
            <h2>Daftar Tugas</h2>
            <div id="taskList">
                Memuat tugas...
            </div>
        </section>
    </main>

    <script src="assets/js/script.js"></script>
</body>
</html>
