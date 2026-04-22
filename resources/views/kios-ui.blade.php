<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kios Publik - Manajemen Barang</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Poppins', sans-serif;
        }

        body{
            background: linear-gradient(135deg, #eef4ff 0%, #f8fbff 50%, #edf7ff 100%);
            min-height:100vh;
            color:#1e293b;
        }

        .container{
            width:min(1180px, 92%);
            margin:40px auto;
        }

        .topbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:20px;
            flex-wrap:wrap;
            margin-bottom:28px;
        }

        .title-wrap h1{
            font-size:32px;
            font-weight:800;
            color:#0f172a;
            margin-bottom:6px;
        }

        .title-wrap p{
            color:#64748b;
            font-size:14px;
        }

        .refresh-btn{
            background:linear-gradient(135deg, #2563eb, #1d4ed8);
            color:#fff;
            border:none;
            padding:12px 18px;
            border-radius:14px;
            font-weight:600;
            cursor:pointer;
            box-shadow:0 10px 20px rgba(37,99,235,0.18);
            transition:0.25s;
        }

        .refresh-btn:hover{
            transform:translateY(-2px);
        }

        .hero{
            background:linear-gradient(135deg, #1d4ed8, #2563eb, #3b82f6);
            color:#fff;
            border-radius:28px;
            padding:28px;
            box-shadow:0 18px 40px rgba(37,99,235,0.22);
            margin-bottom:24px;
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:20px;
            flex-wrap:wrap;
        }

        .hero h2{
            font-size:26px;
            font-weight:800;
            margin-bottom:8px;
        }

        .hero p{
            font-size:14px;
            color:rgba(255,255,255,0.88);
            max-width:650px;
            line-height:1.7;
        }

        .hero-badge{
            background:rgba(255,255,255,0.16);
            border:1px solid rgba(255,255,255,0.25);
            padding:14px 18px;
            border-radius:18px;
            min-width:180px;
            backdrop-filter:blur(8px);
        }

        .hero-badge small{
            display:block;
            font-size:12px;
            color:rgba(255,255,255,0.82);
            margin-bottom:5px;
        }

        .hero-badge strong{
            font-size:24px;
            font-weight:800;
        }

        .stats{
            display:grid;
            grid-template-columns:repeat(3, 1fr);
            gap:18px;
            margin-bottom:24px;
        }

        .stat-card{
            background:#fff;
            border-radius:22px;
            padding:22px;
            box-shadow:0 10px 30px rgba(15,23,42,0.08);
            border:1px solid rgba(226,232,240,0.8);
        }

        .stat-card p{
            color:#64748b;
            font-size:13px;
            margin-bottom:10px;
            font-weight:600;
        }

        .stat-card h3{
            font-size:28px;
            color:#0f172a;
            font-weight:800;
        }

        .content{
            display:grid;
            grid-template-columns:360px 1fr;
            gap:24px;
        }

        .card{
            background:#fff;
            border-radius:24px;
            padding:24px;
            box-shadow:0 12px 30px rgba(15,23,42,0.08);
            border:1px solid rgba(226,232,240,0.85);
        }

        .card-title{
            font-size:20px;
            font-weight:800;
            margin-bottom:18px;
            color:#0f172a;
        }

        .form-group{
            margin-bottom:16px;
        }

        .form-group label{
            display:block;
            font-size:14px;
            font-weight:600;
            margin-bottom:8px;
            color:#334155;
        }

        .form-control{
            width:100%;
            border:1px solid #dbe2ea;
            background:#f8fafc;
            border-radius:14px;
            padding:13px 14px;
            font-size:14px;
            outline:none;
            transition:0.2s;
        }

        .form-control:focus{
            border-color:#3b82f6;
            background:#fff;
            box-shadow:0 0 0 4px rgba(59,130,246,0.12);
        }

        .form-actions{
            display:flex;
            gap:10px;
            flex-wrap:wrap;
            margin-top:10px;
        }

        .btn{
            border:none;
            border-radius:14px;
            padding:12px 16px;
            font-size:14px;
            font-weight:600;
            cursor:pointer;
            transition:0.2s;
        }

        .btn:hover{
            transform:translateY(-1px);
        }

        .btn-primary{
            background:linear-gradient(135deg, #2563eb, #1d4ed8);
            color:#fff;
        }

        .btn-secondary{
            background:#e2e8f0;
            color:#0f172a;
        }

        .btn-edit{
            background:#f59e0b;
            color:#fff;
            padding:8px 12px;
            font-size:13px;
            border-radius:10px;
        }

        .btn-delete{
            background:#ef4444;
            color:#fff;
            padding:8px 12px;
            font-size:13px;
            border-radius:10px;
        }

        .toolbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
            gap:12px;
            flex-wrap:wrap;
            margin-bottom:18px;
        }

        .search-box{
            max-width:280px;
            width:100%;
        }

        .table-wrap{
            overflow-x:auto;
            border:1px solid #edf2f7;
            border-radius:18px;
        }

        table{
            width:100%;
            border-collapse:collapse;
            min-width:860px;
        }

        thead{
            background:#f8fafc;
        }

        th, td{
            padding:15px 16px;
            text-align:left;
            font-size:14px;
            border-bottom:1px solid #eef2f7;
        }

        th{
            color:#475569;
            font-weight:700;
        }

        td{
            color:#334155;
        }

        .price{
            font-weight:700;
            color:#1d4ed8;
        }

        .stok-badge{
            display:inline-block;
            padding:6px 12px;
            border-radius:999px;
            font-size:12px;
            font-weight:700;
        }

        .stok-low{
            background:#fee2e2;
            color:#b91c1c;
        }

        .stok-ok{
            background:#dcfce7;
            color:#166534;
        }

        .aksi{
            display:flex;
            gap:8px;
            flex-wrap:wrap;
        }

        .message{
            margin-bottom:18px;
            padding:14px 16px;
            border-radius:16px;
            font-size:14px;
            display:none;
            font-weight:500;
        }

        .message.success{
            background:#dcfce7;
            color:#166534;
            border:1px solid #bbf7d0;
        }

        .message.error{
            background:#fee2e2;
            color:#991b1b;
            border:1px solid #fecaca;
        }

        .empty{
            padding:28px;
            text-align:center;
            color:#64748b;
        }

        .loading{
            padding:28px;
            text-align:center;
            color:#64748b;
        }

        @media(max-width: 980px){
            .content{
                grid-template-columns:1fr;
            }

            .stats{
                grid-template-columns:1fr;
            }
        }

        @media(max-width: 640px){
            .title-wrap h1{
                font-size:26px;
            }

            .hero h2{
                font-size:22px;
            }

            .card{
                padding:18px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="topbar">
            <div class="title-wrap">

            </div>
            <button class="refresh-btn" onclick="loadBarang()">Refresh Data</button>
        </div>

        <div class="hero">
            <div>
                <h2>Dashboard Manajemen Barang Kios</h2>
                <p>
                    Halaman untuk menampilkan, menambah, mengubah, dan menghapus data barang
                    dari API kios publik.
                </p>
            </div>
            <div class="hero-badge">
                <small>Status Data</small>
                <strong id="heroTotal">0 Barang</strong>
            </div>
        </div>

        <div id="messageBox" class="message"></div>

        <div class="stats">
            <div class="stat-card">
                <p>Total Barang</p>
                <h3 id="totalBarang">0</h3>
            </div>
            <div class="stat-card">
                <p>Total Stok</p>
                <h3 id="totalStok">0</h3>
            </div>
            <div class="stat-card">
                <p>Total Nilai Barang</p>
                <h3 id="totalNilai">Rp 0</h3>
            </div>
        </div>

        <div class="content">
            <div class="card">
                <div class="card-title" id="formTitle">Tambah Barang</div>

                <form id="barangForm">
                    <input type="hidden" id="barangId">

                    <div class="form-group">
                        <label for="nama_barang">Nama Barang</label>
                        <input type="text" id="nama_barang" class="form-control" placeholder="Masukkan nama barang" required>
                    </div>

                    <div class="form-group">
                        <label for="kategori">Kategori</label>
                        <input type="text" id="kategori" class="form-control" placeholder="Masukkan kategori" required>
                    </div>

                    <div class="form-group">
                        <label for="harga">Harga</label>
                        <input type="number" id="harga" class="form-control" placeholder="Masukkan harga" required>
                    </div>

                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" id="stok" class="form-control" placeholder="Masukkan stok" required>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary" id="submitBtn">Simpan Barang</button>
                        <button type="button" class="btn btn-secondary" onclick="resetForm()">Reset</button>
                    </div>
                </form>
            </div>

            <div class="card">
                <div class="toolbar">
                    <div class="card-title" style="margin-bottom:0;">Daftar Barang</div>
                    <input type="text" id="searchInput" class="form-control search-box" placeholder="Cari nama atau kategori">
                </div>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>ID</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="barangTableBody">
                            <tr>
                                <td colspan="7" class="loading">Memuat data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        const API_URL = '/api/barang';
        let barangData = [];

        function showMessage(message, type = 'success') {
            const box = document.getElementById('messageBox');
            box.className = `message ${type}`;
            box.style.display = 'block';
            box.textContent = message;

            setTimeout(() => {
                box.style.display = 'none';
            }, 3000);
        }

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                maximumFractionDigits: 0
            }).format(number || 0);
        }

        function updateStats(data) {
            const totalBarang = data.length;
            const totalStok = data.reduce((sum, item) => sum + Number(item.stok || 0), 0);
            const totalNilai = data.reduce((sum, item) => sum + (Number(item.harga || 0) * Number(item.stok || 0)), 0);

            document.getElementById('totalBarang').textContent = totalBarang;
            document.getElementById('totalStok').textContent = totalStok;
            document.getElementById('totalNilai').textContent = formatRupiah(totalNilai);
            document.getElementById('heroTotal').textContent = `${totalBarang} Barang`;
        }

        function renderTable(data) {
            const tbody = document.getElementById('barangTableBody');

            if (!data.length) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="7" class="empty">Data barang belum tersedia.</td>
                    </tr>
                `;
                updateStats([]);
                return;
            }

            tbody.innerHTML = data.map((item, index) => `
                <tr>
                    <td>${index + 1}</td>
                    <td>${item.id}</td>
                    <td>${item.nama_barang}</td>
                    <td>${item.kategori}</td>
                    <td class="price">${formatRupiah(item.harga)}</td>
                    <td>
                        <span class="stok-badge ${Number(item.stok) <= 5 ? 'stok-low' : 'stok-ok'}">
                            ${item.stok}
                        </span>
                    </td>
                    <td>
                        <div class="aksi">
                            <button class="btn btn-edit" onclick="editBarang(${item.id})">Edit</button>
                            <button class="btn btn-delete" onclick="deleteBarang(${item.id})">Hapus</button>
                        </div>
                    </td>
                </tr>
            `).join('');

            updateStats(data);
        }

        async function loadBarang() {
            try {
                document.getElementById('barangTableBody').innerHTML = `
                    <tr>
                        <td colspan="7" class="loading">Memuat data...</td>
                    </tr>
                `;

                const response = await fetch(API_URL, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Gagal mengambil data');
                }

                barangData = result.data || [];
                renderTable(barangData);
            } catch (error) {
                showMessage(error.message, 'error');
                document.getElementById('barangTableBody').innerHTML = `
                    <tr>
                        <td colspan="7" class="empty">Gagal memuat data.</td>
                    </tr>
                `;
            }
        }

        function resetForm() {
            document.getElementById('barangForm').reset();
            document.getElementById('barangId').value = '';
            document.getElementById('formTitle').textContent = 'Tambah Barang';
            document.getElementById('submitBtn').textContent = 'Simpan Barang';
        }

        async function editBarang(id) {
            try {
                const response = await fetch(`${API_URL}/${id}`, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Gagal mengambil detail barang');
                }

                const item = result.data;

                document.getElementById('barangId').value = item.id;
                document.getElementById('nama_barang').value = item.nama_barang;
                document.getElementById('kategori').value = item.kategori;
                document.getElementById('harga').value = item.harga;
                document.getElementById('stok').value = item.stok;

                document.getElementById('formTitle').textContent = 'Edit Barang';
                document.getElementById('submitBtn').textContent = 'Update Barang';

                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            } catch (error) {
                showMessage(error.message, 'error');
            }
        }

        async function deleteBarang(id) {
            if (!confirm('Yakin ingin menghapus barang ini?')) return;

            try {
                const response = await fetch(`${API_URL}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (!response.ok) {
                    throw new Error(result.message || 'Gagal menghapus barang');
                }

                showMessage(result.message || 'Barang berhasil dihapus');
                loadBarang();
                resetForm();
            } catch (error) {
                showMessage(error.message, 'error');
            }
        }

        document.getElementById('barangForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const id = document.getElementById('barangId').value;

            const payload = {
                nama_barang: document.getElementById('nama_barang').value,
                kategori: document.getElementById('kategori').value,
                harga: document.getElementById('harga').value,
                stok: document.getElementById('stok').value
            };

            const isEdit = !!id;
            const url = isEdit ? `${API_URL}/${id}` : API_URL;
            const method = isEdit ? 'PUT' : 'POST';

            try {
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const result = await response.json();

                if (!response.ok) {
                    if (result.errors) {
                        const errorText = Object.values(result.errors).flat().join(', ');
                        throw new Error(errorText);
                    }
                    throw new Error(result.message || 'Gagal menyimpan data');
                }

                showMessage(result.message || (isEdit ? 'Barang berhasil diupdate' : 'Barang berhasil ditambahkan'));
                resetForm();
                loadBarang();
            } catch (error) {
                showMessage(error.message, 'error');
            }
        });

        document.getElementById('searchInput').addEventListener('input', function() {
            const keyword = this.value.toLowerCase().trim();

            const filtered = barangData.filter(item =>
                item.nama_barang.toLowerCase().includes(keyword) ||
                item.kategori.toLowerCase().includes(keyword)
            );

            renderTable(filtered);
        });

        loadBarang();
    </script>
</body>
</html>
