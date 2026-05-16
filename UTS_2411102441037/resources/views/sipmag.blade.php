<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIPMAG UMKT</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #eff6ff;
            color: #0f172a;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            background: radial-gradient(circle at top left, rgba(59, 130, 246, 0.25), transparent 25%),
                        radial-gradient(circle at top right, rgba(34, 197, 94, 0.18), transparent 28%),
                        radial-gradient(circle at bottom left, rgba(168, 85, 247, 0.12), transparent 22%),
                        linear-gradient(180deg, #dbeafe 0%, #eff6ff 35%, #f8fafc 100%);
        }
        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background-image: url('data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="120" height="120" viewBox="0 0 120 120"%3E%3Ccircle cx="60" cy="60" r="60" fill="rgba(255,255,255,0.16)"/%3E%3C/svg%3E');
            opacity: 0.24;
            pointer-events: none;
            mix-blend-mode: lighten;
        }
        body, button, input, select, textarea { font-family: inherit; }
        .page { max-width: 1240px; margin: 0 auto; padding: 28px 24px 40px; }
        .hero { display: grid; gap: 22px; margin-bottom: 28px; }
        .hero-top { display: flex; flex-direction: column; gap: 16px; }
        .hero-badge { display: inline-flex; align-items: center; gap: 10px; background: rgba(59,130,246,.14); color: #1d4ed8; padding: 10px 16px; border-radius: 999px; font-weight: 700; font-size: .95rem; width: fit-content; }
        .hero-title { margin: 0; font-size: clamp(2.5rem, 4.6vw, 4rem); line-height: 1.02; letter-spacing: -.03em; color: #0f172a; }
        .hero-text { margin: 0; max-width: 760px; color: #475569; font-size: 1.05rem; line-height: 1.8; }
        .hero-grid { display: grid; gap: 16px; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); }
        .hero-card { border-radius: 24px; background: rgba(255,255,255,.95); border: 1px solid rgba(148,163,184,.24); padding: 22px; box-shadow: 0 16px 40px rgba(15,23,42,.08); }
        .hero-card h2 { margin: 0 0 10px; font-size: 1.15rem; color: #0f172a; }
        .hero-card p { color: #475569; margin: 0; }
        .panel {
            background: linear-gradient(180deg, rgba(255,255,255,0.98), rgba(248,250,252,0.96));
            border-radius: 32px;
            box-shadow: 0 32px 90px rgba(15,23,42,.12);
            padding: 34px;
            border: 1px solid rgba(148,163,184,.16);
        }
        .section-title { display: flex; align-items: center; justify-content: space-between; gap: 24px; margin-bottom: 26px; }
        .section-title h3 { margin: 0; font-size: 1.4rem; color: #0f172a; }
        .pill-list { display: flex; flex-wrap: wrap; gap: 10px; }
        .pill { display: inline-flex; align-items: center; gap: 8px; padding: 10px 14px; border-radius: 999px; background: #eff6ff; color: #2563eb; font-size: .92rem; font-weight: 600; }
        .grid-3 { display: grid; gap: 20px; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); }
        .card { background: #ffffff; border: 1px solid rgba(148,163,184,.18); border-radius: 24px; padding: 26px; transition: transform .25s ease, box-shadow .25s ease, border-color .25s ease; }
        .card:hover { transform: translateY(-5px); box-shadow: 0 22px 40px rgba(15,23,42,.09); border-color: rgba(59,130,246,.26); }
        .card h3 { margin: 0 0 14px; font-size: 1.12rem; letter-spacing: -.01em; }
        .card p { margin: 0; color: #475569; line-height: 1.75; }
        .field { display: grid; gap: 10px; margin-bottom: 18px; }
        label { font-size: .95rem; color: #334155; font-weight: 700; }
        input, select, textarea { border-radius: 16px; border: 1px solid #cbd5e1; background: #f8fafc; padding: 14px 16px; width: 100%; color: #0f172a; }
        select { appearance: none; }
        textarea { min-height: 130px; resize: vertical; }
        button { border: 0; border-radius: 16px; padding: 14px 18px; font-weight: 700; cursor: pointer; transition: transform .2s ease, box-shadow .2s ease, background .2s ease; }
        button:hover { transform: translateY(-1px); }
        .btn-primary { background: linear-gradient(135deg, #2563eb 0%, #3b82f6 100%); color: white; box-shadow: 0 14px 28px rgba(59,130,246,.22); }
        .btn-secondary { background: #e0f2fe; color: #0f172a; }
        .buttons { display: grid; gap: 12px; margin-top: 12px; }
        .actions { display: grid; gap: 24px; }
        .result { background: #0f172a; color: #e2e8f0; border-radius: 24px; padding: 24px; font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", monospace; overflow-x: auto; max-height: 420px; }
        .footer { margin-top: 28px; color: #475569; font-size: .92rem; display:flex; flex-wrap: wrap; gap: 12px; }
        .footer code { background: rgba(148,163,184,.16); border-radius: 10px; padding: 4px 8px; }
        .footer a { color: #2563eb; text-decoration: none; }
        .feature-list { display: grid; gap: 14px; }
        .feature-item { display: flex; gap: 14px; align-items: flex-start; }
        .feature-icon { width: 42px; height: 42px; display: grid; place-items: center; border-radius: 14px; background: #eff6ff; color: #2563eb; flex-shrink: 0; }
        .feature-item span { font-weight: 700; color: #0f172a; }
        @media (max-width: 860px) {
            .hero-grid { grid-template-columns: 1fr; }
            .grid-3 { grid-template-columns: 1fr; }
            .page { padding: 22px 16px 32px; }
        }
    </style>
</head>
<body>
    <div class="page">
        <section class="hero">
            <div class="hero-top">
                <span class="hero-badge">SIPMAG UMKT</span>
                <h1 class="hero-title">Digitalisasi Pengelolaan Magang Fakultas Sains & Teknologi</h1>
                <p class="hero-text">Sistem informasi magang terintegrasi untuk mengubah proses manual dari surat, Excel dan WhatsApp menjadi lebih cepat, tersistem, dan profesional.</p>
            </div>

            <div class="hero-grid">
                <div class="hero-card">
                    <h2>Role Tersedia</h2>
                    <p>4 role utama: Mahasiswa, Dosen Pembimbing, Admin Program Studi, dan Perusahaan Mitra dengan akses dan alur kerja berbeda.</p>
                </div>
                <div class="hero-card">
                    <h2>Fitur Utama</h2>
                    <ul class="feature-list">
                        <li class="feature-item"><span class="feature-icon">📄</span><div><strong>Pengajuan Magang</strong> lewat formulir online untuk mahasiswa.</div></li>
                        <li class="feature-item"><span class="feature-icon">✅</span><div><strong>Persetujuan Terstruktur</strong> untuk admin dan perusahaan mitra.</div></li>
                        <li class="feature-item"><span class="feature-icon">📝</span><div><strong>Laporan Magang</strong> bisa dikirim langsung oleh mahasiswa.</div></li>
                    </ul>
                </div>
                <div class="hero-card">
                    <h2>Manfaat</h2>
                    <p>Kurangi pekerjaan manual, pantau status secara realtime, dan simpan data perusahaan serta pelaporan magang dalam satu sistem.</p>
                </div>
            </div>
        </section>

        <div class="panel">
            <div class="section-title">
                <h3>Kontrol SIPMAG</h3>
                <div class="pill-list">
                    <span class="pill">Automation</span>
                    <span class="pill">Role-based</span>
                    <span class="pill">Interactive</span>
                    <span class="pill">Modern UI</span>
                </div>
            </div>

            <div class="grid-3">
                <div class="card">
                    <h3>Role & User</h3>
                    <div class="field">
                        <label for="role">Pilih Role</label>
                        <select id="role">
                            <option value="mahasiswa">Mahasiswa</option>
                            <option value="dosen">Dosen Pembimbing</option>
                            <option value="admin">Admin Program Studi</option>
                            <option value="perusahaan">Perusahaan Mitra</option>
                        </select>
                    </div>
                    <div class="field">
                        <label for="user_id">User ID</label>
                        <input id="user_id" type="number" value="1" min="1">
                    </div>
                    <div class="field">
                        <label for="company_id">Company ID</label>
                        <input id="company_id" type="number" value="1" min="1">
                    </div>
                    <div class="buttons">
                        <button class="btn-primary" type="button" onclick="callDashboard()">Lihat Dashboard</button>
                        <button class="btn-secondary" type="button" onclick="callApplications()">Daftar Aplikasi</button>
                        <button class="btn-secondary" type="button" onclick="loadSampleData()">Muat Data Awal</button>
                    </div>
                </div>

                <div class="card">
                    <h3>Pengajuan & Laporan</h3>
                    <div class="field">
                        <label for="title">Judul Pengajuan</label>
                        <input id="title" type="text" value="Magang Industri" placeholder="Judul pengajuan magang">
                    </div>
                    <div class="field">
                        <label for="description">Deskripsi</label>
                        <textarea id="description">Pengajuan magang untuk mendukung kurikulum.</textarea>
                    </div>
                    <div class="field">
                        <label for="report_text">Laporan Magang</label>
                        <textarea id="report_text">Laporan magang tahap awal.</textarea>
                    </div>
                    <div class="buttons">
                        <button class="btn-primary" type="button" onclick="applyInternship()">Ajukan Magang</button>
                        <button class="btn-secondary" type="button" onclick="submitReport()">Kirim Laporan</button>
                    </div>
                </div>

                <div class="card actions">
                    <div>
                        <h3>Manajemen Aplikasi</h3>
                        <div class="field">
                            <label for="application_id">Application ID</label>
                            <input id="application_id" type="number" value="1" min="1">
                        </div>
                        <div class="field">
                            <label for="status">Status</label>
                            <select id="status">
                                <option value="disetujui">Disetujui</option>
                                <option value="ditolak">Ditolak</option>
                                <option value="menunggu">Menunggu</option>
                            </select>
                        </div>
                        <button class="btn-primary" type="button" onclick="updateStatus()">Perbarui Status</button>
                    </div>
                    <div>
                        <h3>Penugasan Dosen</h3>
                        <div class="field">
                            <label for="supervisor_id">Supervisor ID</label>
                            <input id="supervisor_id" type="number" value="2" min="1">
                        </div>
                        <button class="btn-secondary" type="button" onclick="assignSupervisor()">Tugaskan Dosen</button>
                    </div>
                    <div>
                        <h3>Tambah Perusahaan</h3>
                        <div class="field">
                            <label for="company_name">Nama Perusahaan</label>
                            <input id="company_name" type="text" value="PT Mitra Karya">
                        </div>
                        <div class="field">
                            <label for="company_contact">Kontak</label>
                            <input id="company_contact" type="text" value="hr@mitra.com">
                        </div>
                        <div class="field">
                            <label for="company_sector">Sektor</label>
                            <input id="company_sector" type="text" value="Teknologi">
                        </div>
                        <button class="btn-secondary" type="button" onclick="createCompany()">Tambah Perusahaan</button>
                    </div>
                </div>
            </div>

            <div class="card" style="margin-top: 24px;">
                <h3>Hasil API</h3>
                <pre id="output" class="result">Silakan pilih role dan aksi untuk melihat hasil di sini.</pre>
            </div>

            <div class="footer">
                <span>Root Route: <code>/</code></span>
                <span>Home Route: <code>/sipmag</code></span>
                <span>Controller: <code>app/Http/Controllers/Controller.php</code></span>
                <span>Routes: <code>routes/web.php</code></span>
            </div>
        </div>
    </div>

    <script>
        const outputEl = document.getElementById('output');
        const baseUrl = window.location.origin;

        function getPayload() {
            return {
                role: document.getElementById('role').value,
                user_id: document.getElementById('user_id').value,
                company_id: document.getElementById('company_id').value,
            };
        }

        async function request(url, method = 'GET', body = null) {
            const options = { method, headers: { 'Content-Type': 'application/json' } };
            if (body) options.body = JSON.stringify(body);
            const response = await fetch(url, options);
            const data = await response.json();
            outputEl.textContent = JSON.stringify({ url, method, request: body, response: data }, null, 2);
            return data;
        }

        function loadSampleData() {
            request(`${baseUrl}/sipmag/sample-data`);
        }

        function callDashboard() {
            const params = new URLSearchParams(getPayload());
            request(`${baseUrl}/sipmag/dashboard?${params}`);
        }

        function callApplications() {
            const params = new URLSearchParams(getPayload());
            request(`${baseUrl}/sipmag/applications?${params}`);
        }

        function applyInternship() {
            const body = { ...getPayload(), title: document.getElementById('title').value, description: document.getElementById('description').value, student_id: parseInt(document.getElementById('user_id').value, 10), company_id: parseInt(document.getElementById('company_id').value, 10) };
            request(`${baseUrl}/sipmag/apply`, 'POST', body);
        }

        function updateStatus() {
            const applicationId = document.getElementById('application_id').value;
            const body = { ...getPayload(), status: document.getElementById('status').value };
            request(`${baseUrl}/sipmag/application/${applicationId}/status`, 'POST', body);
        }

        function assignSupervisor() {
            const applicationId = document.getElementById('application_id').value;
            const body = { ...getPayload(), supervisor_id: parseInt(document.getElementById('supervisor_id').value, 10) };
            request(`${baseUrl}/sipmag/application/${applicationId}/supervisor`, 'POST', body);
        }

        function submitReport() {
            const applicationId = document.getElementById('application_id').value;
            const body = { ...getPayload(), student_id: parseInt(document.getElementById('user_id').value, 10), report: document.getElementById('report_text').value };
            request(`${baseUrl}/sipmag/application/${applicationId}/report`, 'POST', body);
        }

        function createCompany() {
            const body = { ...getPayload(), name: document.getElementById('company_name').value, contact: document.getElementById('company_contact').value, sector: document.getElementById('company_sector').value };
            request(`${baseUrl}/sipmag/company`, 'POST', body);
        }
    </script>
</body>
</html>
