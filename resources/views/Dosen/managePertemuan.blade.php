<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pertemuan | Portal Akademik</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --sidebar-bg: #1a2035;
            --sidebar-width: 260px;
            --accent: #4f8ef7;
            --accent-green: #22c55e;
            --accent-orange: #f59e0b;
            --accent-purple: #a855f7;
            --accent-red: #ef4444;
            --bg: #f1f5fb;
            --white: #ffffff;
            --text-dark: #1e293b;
            --text-mid: #64748b;
            --text-light: #94a3b8;
            --border: #e2e8f0;
            --shadow: 0 2px 12px rgba(0,0,0,0.07);
            --radius: 14px;
            --radius-sm: 8px;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text-dark);
            display: flex;
            min-height: 100vh;
        }

        /* ── SIDEBAR ────────────────────────────────── */
        .sidebar {
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0;
            height: 100vh;
            z-index: 100;
        }

        .sidebar-profile {
            padding: 32px 20px 24px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.07);
        }

        .sidebar-avatar {
            width: 72px; height: 72px;
            border-radius: 50%;
            background: linear-gradient(135deg, #4f8ef7, #7c3aed);
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 14px;
            font-size: 28px; color: #fff;
        }

        .sidebar-name {
            font-weight: 700;
            font-size: 15px;
            color: #fff;
            line-height: 1.3;
        }

        .sidebar-role {
            font-size: 12px;
            color: #94a3b8;
            margin-top: 4px;
        }

        .sidebar-nav {
            flex: 1;
            padding: 20px 12px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            border-radius: 10px;
            color: #94a3b8;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
        }

        .nav-item:hover { background: rgba(255,255,255,0.07); color: #fff; }
        .nav-item.active { background: rgba(79,142,247,0.18); color: #4f8ef7; }
        .nav-item i { width: 18px; text-align: center; font-size: 15px; }

        .sidebar-logout {
            padding: 16px 12px 24px;
        }

        .btn-logout {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            width: 100%;
            padding: 11px;
            border-radius: 10px;
            background: rgba(239,68,68,0.15);
            color: #ef4444;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: background 0.2s;
        }
        .btn-logout:hover { background: rgba(239,68,68,0.28); }

        /* ── MAIN ───────────────────────────────────── */
        .main {
            flex: 1;
            padding: 32px 32px 48px;
            min-height: 100vh;
            margin-left: var(--sidebar-width);
        }

        /* ── PAGE HEADER ────────────────────────────── */
        .page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 28px;
        }

        .page-title {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .page-title i {
            font-size: 22px;
            color: var(--accent);
        }

        .page-title h1 {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .btn-add {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background: var(--accent-green);
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: opacity 0.2s;
        }
        .btn-add:hover { opacity: 0.85; }

        /* ── FILTER CARD ────────────────────────────── */
        .filter-card {
            background: var(--white);
            border-radius: var(--radius);
            padding: 20px 24px;
            box-shadow: var(--shadow);
            margin-bottom: 24px;
            display: flex;
            gap: 20px;
            align-items: flex-end;
            flex-wrap: wrap;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
            flex: 1;
            min-width: 200px;
        }

        .filter-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--text-mid);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .filter-select {
            padding: 10px 14px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-size: 14px;
            color: var(--text-dark);
            background: var(--white);
            cursor: pointer;
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%2364748b' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            padding-right: 36px;
            transition: border-color 0.2s;
        }
        .filter-select:focus { outline: none; border-color: var(--accent); }

        .btn-apply {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            transition: opacity 0.2s;
        }
        .btn-apply:hover { opacity: 0.85; }

        /* ── TABLE CARD ─────────────────────────────── */
        .table-card {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .table-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px 24px;
            border-bottom: 1px solid var(--border);
        }

        .table-title {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 16px;
            font-weight: 700;
            color: var(--text-dark);
        }

        .table-search {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            width: 240px;
        }

        .table-search input {
            border: none;
            outline: none;
            font-family: inherit;
            font-size: 13px;
            color: var(--text-dark);
            background: transparent;
            width: 100%;
        }

        .table-search input::placeholder { color: var(--text-light); }
        .table-search i { color: var(--text-light); font-size: 13px; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            padding: 13px 18px;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-mid);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: background 0.15s;
        }
        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #f8fafc; }

        td {
            padding: 14px 18px;
            font-size: 13.5px;
            color: var(--text-dark);
            vertical-align: middle;
        }

        .td-name { font-weight: 600; }
        .td-num  { font-weight: 600; }
        .td-desc { color: var(--text-mid); font-size: 12.5px; line-height: 1.4; }

        /* Status badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        .badge-aktif    { background: rgba(34,197,94,0.12); color: #15803d; }
        .badge-draft    { background: rgba(245,158,11,0.12); color: #b45309; }
        .badge-dot {
            width: 6px; height: 6px;
            border-radius: 50%;
            background: currentColor;
        }

        /* Action buttons */
        .actions {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .btn-action {
            width: 32px; height: 32px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            transition: opacity 0.2s, transform 0.15s;
            text-decoration: none;
        }
        .btn-action:hover { opacity: 0.8; transform: scale(1.08); }

        .btn-edit     { background: rgba(79,142,247,0.15); color: #1d4ed8; }
        .btn-delete   { background: rgba(239,68,68,0.15);  color: #dc2626; }

        /* Empty state */
        .empty-state {
            padding: 60px 20px;
            text-align: center;
            color: var(--text-mid);
        }
        .empty-state i { font-size: 40px; margin-bottom: 14px; opacity: 0.4; }
        .empty-state p { font-size: 15px; }

        /* ── PAGINATION ──────────────────────────────── */
        .pagination-wrap {
            padding: 20px 24px;
            border-top: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
            background: #fafbfc;
        }

        .pagination-info {
            font-size: 13px;
            color: var(--text-mid);
            font-weight: 500;
            min-width: fit-content;
        }

        .pagination {
            display: flex;
            align-items: center;
            gap: 6px;
            list-style: none;
        }

        .pagination li {
            display: flex;
        }

        .pagination li a,
        .pagination li span {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 38px;
            height: 38px;
            padding: 0 8px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            color: var(--text-mid);
            border: 1.5px solid var(--border);
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            line-height: 1;
            background: var(--white);
            cursor: pointer;
            user-select: none;
        }

        .pagination li a:hover:not(.disabled) {
            background: rgba(79, 142, 247, 0.08);
            color: var(--accent);
            border-color: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(79, 142, 247, 0.15);
        }

        .pagination li.active span,
        .pagination li span[aria-current="page"] {
            background: var(--accent);
            color: #fff;
            border-color: var(--accent);
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(79, 142, 247, 0.25);
        }

        .pagination li.disabled span {
            opacity: 0.35;
            cursor: not-allowed;
            background: #f1f5fb;
            color: var(--text-light);
        }

        .pagination li a[rel="prev"],
        .pagination li a[rel="next"] {
            color: var(--text-mid);
            font-weight: 700;
        }

        .pagination li a[rel="prev"]:hover,
        .pagination li a[rel="next"]:hover {
            background: var(--accent);
            color: #fff;
            border-color: var(--accent);
        }

        .pagination li span:not([aria-current="page"]) {
            opacity: 0.6;
            cursor: default;
            border: none;
            padding: 0 2px;
        }

        .pagination li a svg,
        .pagination li span svg {
            width: 14px !important;
            height: 14px !important;
            stroke-width: 2;
        }

        /* ── MODAL ───────────────────────────────────── */
        .modal-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.45);
            z-index: 200;
            align-items: center;
            justify-content: center;
        }
        .modal-overlay.open { display: flex; }

        .modal {
            background: var(--white);
            border-radius: var(--radius);
            padding: 28px 32px;
            width: 500px;
            max-width: 95vw;
            box-shadow: 0 20px 60px rgba(0,0,0,0.18);
        }

        .modal h3 {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 20px;
            color: var(--text-dark);
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: var(--text-mid);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            margin-bottom: 6px;
        }

        .form-group input,
        .form-group select,
        .form-group textarea {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-size: 14px;
            color: var(--text-dark);
            transition: border-color 0.2s;
        }

        .form-group select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' viewBox='0 0 12 8'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%2364748b' stroke-width='1.5' fill='none' stroke-linecap='round'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 12px center;
            padding-right: 36px;
        }

        .form-group input:focus,
        .form-group select:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: var(--accent);
        }

        .modal-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 24px;
        }

        .btn-cancel {
            padding: 10px 20px;
            border: 1.5px solid var(--border);
            border-radius: var(--radius-sm);
            background: transparent;
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-mid);
            cursor: pointer;
        }

        .btn-save {
            padding: 10px 24px;
            background: var(--accent);
            border: none;
            border-radius: var(--radius-sm);
            font-family: inherit;
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            transition: opacity 0.2s;
        }
        .btn-save:hover { opacity: 0.85; }

        /* Alert */
        .alert {
            padding: 12px 18px;
            border-radius: var(--radius-sm);
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
        }
        .alert-success { background: rgba(34,197,94,0.1); color: #15803d; border-left: 4px solid #22c55e; }
        .alert-error   { background: rgba(239,68,68,0.1); color: #dc2626; border-left: 4px solid #ef4444; }

        @media (max-width: 900px) {
            .main { padding: 20px 16px 40px; }
        }
    </style>
</head>
<body>

<!-- ── SIDEBAR ────────────────────────────────────────── -->
@include('dosen.partials.sidebar')

<!-- ── MAIN ───────────────────────────────────────────── -->
<main class="main">

    <!-- Page Header -->
    <div class="page-header">
        <div class="page-title">
            <i class="fas fa-calendar-alt"></i>
            <h1>Kelola Pertemuan</h1>
        </div>
        <button class="btn-add" onclick="openAddModal()">
            <i class="fas fa-plus"></i> Tambah Pertemuan
        </button>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> {{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}</div>
    @endif

    <!-- Filter -->
    <form method="GET" action="{{ route('managePertemuan') }}">
        <div class="filter-card">
            <div class="filter-group">
                <span class="filter-label"><i class="fas fa-flask"></i> Praktikum</span>
                <select name="praktikum" class="filter-select">
                    <option value="all" {{ $filterPraktikum === 'all' ? 'selected' : '' }}>Semua Praktikum</option>
                    @foreach($praktikums as $p)
                        <option value="{{ $p->id }}" {{ $filterPraktikum == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_praktikum }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn-apply">
                <i class="fas fa-search"></i> Terapkan
            </button>
        </div>
    </form>

    <!-- Table -->
    <div class="table-card">
        <div class="table-header">
            <div class="table-title">
                <i class="fas fa-list-alt" style="color:var(--accent)"></i>
                Daftar Pertemuan
            </div>
            <div class="table-search">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Cari pertemuan...">
            </div>
        </div>

        <div style="overflow-x:auto;">
            <table id="pertemuanTable">
                <thead>
                    <tr>
                        <th>Nama Pertemuan</th>
                        <th>Praktikum</th>
                        <th>Ke</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pertemuans as $pertemuan)
                    <tr class="data-row"
                        data-nama="{{ strtolower($pertemuan->nama_pertemuan ?? '') }}">
                        <td class="td-name">{{ $pertemuan->nama_pertemuan ?? '-' }}</td>
                        <td>{{ $pertemuan->praktikum->nama_praktikum ?? '-' }}</td>
                        <td class="td-num">{{ $pertemuan->pertemuan_ke ?? '-' }}</td>
                        <td class="td-desc">{{ substr($pertemuan->deskripsi_pertemuan ?? '-', 0, 50) }}{{ strlen($pertemuan->deskripsi_pertemuan ?? '') > 50 ? '...' : '' }}</td>
                        <td>
                            <div class="actions">
                                <button class="btn-action btn-edit"
                                        title="Edit"
                                        onclick="openEditModal({{ $pertemuan->id }}, '{{ $pertemuan->nama_pertemuan }}', {{ $pertemuan->id_praktikum }}, {{ $pertemuan->pertemuan_ke }}, '{{ $pertemuan->deskripsi_pertemuan ?? '' }}')">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn-action btn-delete"
                                        title="Hapus"
                                        onclick="confirmDelete({{ $pertemuan->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <p>Tidak ada data pertemuan ditemukan.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($pertemuans->hasPages())
        <div class="pagination-wrap">
            <div class="pagination-info">
                Menampilkan {{ $pertemuans->firstItem() }}–{{ $pertemuans->lastItem() }}
                dari {{ $pertemuans->total() }} data
            </div>
            {{ $pertemuans->appends(request()->query())->links() }}
        </div>
        @endif
    </div>
</main>

<!-- ── MODAL: Add/Edit Pertemuan ──────────────────────────────── -->
<div class="modal-overlay" id="pertemuanModal">
    <div class="modal">
        <h3 id="modalTitle"><i class="fas fa-plus-circle" style="color:var(--accent);margin-right:8px"></i>Tambah Pertemuan</h3>
        <form id="pertemuanForm" method="POST">
            @csrf
            <input type="hidden" id="formMethod" name="_method" value="POST">
            
            <div class="form-group">
                <label>Praktikum</label>
                <select name="id_praktikum" id="praktikumSelect" required>
                    <option value="">-- Pilih Praktikum --</option>
                    @foreach($praktikums as $praktikum)
                        <option value="{{ $praktikum->id }}">{{ $praktikum->nama_praktikum }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Nama Pertemuan</label>
                <input type="text" name="nama_pertemuan" id="namaPertemuan" required placeholder="Misal: Pertemuan 1 - Pengenalan">
            </div>

            <div class="form-group">
                <label>Pertemuan Ke</label>
                <input type="number" name="pertemuan_ke" id="pertemuanKe" min="1" required placeholder="1">
            </div>

            <div class="form-group">
                <label>Deskripsi</label>
                <textarea name="deskripsi_pertemuan" id="deskripsi" rows="3" style="resize:vertical"
                          placeholder="Deskripsi pertemuan (opsional)"></textarea>
            </div>

            <div class="modal-actions">
                <button type="button" class="btn-cancel" onclick="closeModal('pertemuanModal')">Batal</button>
                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Delete form (hidden) -->
<form id="deleteForm" method="POST" style="display:none">
    @csrf
    @method('DELETE')
</form>

<script>
    // Search filter
    document.getElementById('searchInput').addEventListener('input', function() {
        const q = this.value.toLowerCase();
        document.querySelectorAll('.data-row').forEach(row => {
            const nama = row.dataset.nama;
            row.style.display = nama.includes(q) ? '' : 'none';
        });
    });

    function openAddModal() {
        const form = document.getElementById('pertemuanForm');
        const modalTitle = document.getElementById('modalTitle');
        const formMethod = document.getElementById('formMethod');
        
        form.reset();
        form.action = '/dosen/manage-pertemuan';
        formMethod.value = 'POST';
        modalTitle.innerHTML = '<i class="fas fa-plus-circle" style="color:var(--accent);margin-right:8px"></i>Tambah Pertemuan';
        
        document.getElementById('pertemuanModal').classList.add('open');
    }

    function openEditModal(id, nama, praktikumId, pertemuanKe, deskripsi) {
        const form = document.getElementById('pertemuanForm');
        const modalTitle = document.getElementById('modalTitle');
        const formMethod = document.getElementById('formMethod');
        
        form.action = '/dosen/manage-pertemuan/' + id;
        formMethod.value = 'PUT';
        
        document.getElementById('praktikumSelect').value = praktikumId;
        document.getElementById('namaPertemuan').value = nama;
        document.getElementById('pertemuanKe').value = pertemuanKe;
        document.getElementById('deskripsi').value = deskripsi;
        
        modalTitle.innerHTML = '<i class="fas fa-edit" style="color:var(--accent);margin-right:8px"></i>Edit Pertemuan';
        
        document.getElementById('pertemuanModal').classList.add('open');
    }

    function closeModal(id) {
        document.getElementById(id).classList.remove('open');
    }

    function confirmDelete(id) {
        if (confirm('Yakin ingin menghapus pertemuan ini?')) {
            const form = document.getElementById('deleteForm');
            form.action = '/dosen/manage-pertemuan/' + id;
            form.submit();
        }
    }
</script>

</body>
</html>
