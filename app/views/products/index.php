<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Dashboard Produk</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
</head>

<body>

    <h1>Daftar Produk</h1>

    <div class="actions">
        <button class="button" onclick="openProductModal('add')">Tambah Produk</button>
        <button class="button" onclick="openProfileModal()">Profil Saya</button>
        <a href="index.php?controller=auth&action=logout"><button class="button danger">Logout</button></a>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Harga</th>
                <th>Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
                <tr>
                    <td data-label="ID"><?= $p['id'] ?></td>
                    <td data-label="Nama"><?= htmlspecialchars($p['name']) ?></td>
                    <td data-label="Deskripsi"><?= htmlspecialchars($p['description']) ?></td>
                    <td data-label="Harga">Rp <?= number_format($p['price'], 0, ',', '.') ?></td>
                    <td data-label="Dibuat"><?= $p['created'] ?></td>
                    <td data-label="Aksi">
                        <button class="button" style="padding:6px 10px;font-size:13px" onclick='openProductModal("edit", <?= htmlspecialchars(json_encode($p), ENT_QUOTES, "UTF-8") ?>)'>Edit</button>
                        <a href="index.php?controller=product&action=delete&id=<?= $p['id'] ?>" class="button danger" style="padding:6px 10px;font-size:13px" onclick="return confirm('Yakin hapus produk ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <!-- === MODAL TAMBAH / EDIT PRODUK === -->
    <div class="modal-overlay" id="productModal">
        <div class="modal">
            <button class="close-btn" onclick="closeModal('productModal')">×</button>
            <h2 id="modalTitle">Tambah Produk</h2>

            <form id="productForm" method="POST" action="">
                <input type="hidden" name="id" id="productId">
                <label>Nama Produk</label>
                <input type="text" name="name" id="productName" required>
                <label>Deskripsi</label>
                <textarea name="description" id="productDescription"></textarea>
                <label>Harga</label>
                <input type="number" name="price" id="productPrice" step="0.01" required>
                <button type="submit" id="submitButton">Simpan Produk</button>
            </form>
        </div>
    </div>

    <!-- === MODAL PROFIL === -->
    <div class="modal-overlay" id="profileModal">
        <div class="modal">
            <button class="close-btn" onclick="closeModal('profileModal')">×</button>
            <h2>Profil Saya</h2>

            <?php if (!empty($_SESSION['message'])): ?>
                <div class="message success"><?= $_SESSION['message'];
                                                unset($_SESSION['message']); ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php?controller=user&action=edit">
                <label>Nama</label>
                <input type="text" name="name" value="<?= htmlspecialchars($_SESSION['user']['name'] ?? '') ?>" required>
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($_SESSION['user']['username'] ?? '') ?>" readonly>
                <button type="submit">Simpan Perubahan</button>
            </form>

            <p style="text-align:center;margin-top:12px;">
                <a href="#" onclick="openPasswordModal();return false;">Ubah Password</a>
            </p>
        </div>
    </div>

    <!-- === MODAL UBAH PASSWORD === -->
    <div class="modal-overlay" id="passwordModal">
        <div class="modal">
            <button class="close-btn" onclick="closeModal('passwordModal')">×</button>
            <h2>Ubah Password</h2>

            <?php if (!empty($error)): ?>
                <div class="message error"><?= htmlspecialchars($error) ?></div>
            <?php elseif (!empty($success)): ?>
                <div class="message success"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form method="POST" action="index.php?controller=user&action=changePassword">
                <label>Password Lama</label>
                <input type="password" name="old_password" required>
                <label>Password Baru</label>
                <input type="password" name="new_password" required>
                <label>Konfirmasi Password Baru</label>
                <input type="password" name="confirm_password" required>
                <button type="submit">Simpan Password</button>
            </form>
        </div>
    </div>

    <script>
        function openModal(id) {
            document.getElementById(id).style.display = 'flex';
        }

        function closeModal(id) {
            document.getElementById(id).style.display = 'none';
        }

        // Tambah/Edit produk
        function openProductModal(mode, data = null) {
            openModal('productModal');
            const title = document.getElementById('modalTitle');
            const submit = document.getElementById('submitButton');
            const form = document.getElementById('productForm');
            const pid = document.getElementById('productId');
            const name = document.getElementById('productName');
            const desc = document.getElementById('productDescription');
            const price = document.getElementById('productPrice');
            form.reset();

            if (mode === 'add') {
                title.textContent = 'Tambah Produk';
                submit.textContent = 'Simpan Produk';
                form.action = 'index.php?controller=product&action=create';
                pid.value = '';
            } else {
                title.textContent = 'Edit Produk';
                submit.textContent = 'Update Produk';
                form.action = 'index.php?controller=product&action=edit&id=' + data.id;
                pid.value = data.id;
                name.value = data.name;
                desc.value = data.description;
                price.value = data.price;
            }
        }

        function openProfileModal() {
            openModal('profileModal');
        }

        function openPasswordModal() {
            closeModal('profileModal');
            openModal('passwordModal');
        }

        // tutup saat klik di luar
        window.onclick = function(e) {
            document.querySelectorAll('.modal-overlay').forEach(m => {
                if (e.target === m) {
                    m.style.display = 'none';
                }
            });
        };
    </script>

</body>

</html>