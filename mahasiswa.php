<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Form Pendataan Mahasiswa</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }

    body {
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      background-color: #f1f5f9;
      padding: 20px;
    }

    .form-container {
      width: 100%;
      max-width: 460px;
      background-color: #ffffff;
      padding: 28px 32px;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08);
    }

    .form-title {
      font-size: 1.4rem;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 6px;
    }

    .form-subtitle {
      font-size: 0.9rem;
      color: #64748b;
      margin-bottom: 22px;
    }

    .form-group {
      margin-bottom: 18px;
    }

    label.field-label,
    legend.field-label {
      display: block;
      font-size: 0.9rem;
      font-weight: 600;
      color: #1e293b;
      margin-bottom: 7px;
    }

    fieldset {
      border: none;
      padding: 0;
      margin-bottom: 18px;
    }

    input[type="text"],
    select {
      width: 100%;
      padding: 10px 12px;
      font-size: 0.95rem;
      color: #0f172a;
      background-color: #f8fafc;
      border: 1px solid #cbd5e1;
      border-radius: 8px;
      transition: border-color 0.2s, box-shadow 0.2s, background-color 0.2s;
    }

    input[type="text"]:focus,
    select:focus {
      outline: none;
      background-color: #ffffff;
      border-color: #2563eb;
      box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
    }

    .radio-group {
      display: flex;
      gap: 20px;
      padding-top: 2px;
    }

    .radio-option {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      font-size: 0.95rem;
      color: #334155;
      cursor: pointer;
    }

    input[type="radio"] {
      accent-color: #2563eb;
      width: 16px;
      height: 16px;
      cursor: pointer;
    }

    .button-group {
      display: flex;
      gap: 12px;
      margin-top: 24px;
    }

    button {
      flex: 1;
      padding: 11px 16px;
      font-size: 0.95rem;
      font-weight: 600;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      transition: background-color 0.2s, transform 0.05s;
    }

    button:active {
      transform: scale(0.99);
    }

    .btn-submit {
      background-color: #2563eb;
      color: #ffffff;
    }

    .btn-submit:hover {
      background-color: #1d4ed8;
    }

    .btn-reset {
      background-color: #e2e8f0;
      color: #334155;
    }

    .btn-reset:hover {
      background-color: #cbd5e1;
    }
  </style>
</head>
<body>
  <div class="form-container">
    <h1 class="form-title">Form Pendataan Mahasiswa</h1>
    <p class="form-subtitle">Lengkapi data mahasiswa di bawah ini.</p>

    <form action="#" method="post">
      <div class="form-group">
        <label for="nim" class="field-label">NIM</label>
        <input
          type="text"
          id="nim"
          name="nim"
          placeholder="Contoh: 24.11.6001"
          required
        />
      </div>

      <div class="form-group">
        <label for="nama" class="field-label">Nama Lengkap</label>
        <input
          type="text"
          id="nama"
          name="nama"
          placeholder="Masukkan nama lengkap"
          required
        />
      </div>

      <div class="form-group">
        <label for="prodi" class="field-label">Program Studi</label>
        <select id="prodi" name="prodi" required>
          <option value="" disabled selected>-- Pilih Program Studi --</option>
          <option value="Teknik Informatika">Teknik Informatika</option>
          <option value="Sistem Informasi">Sistem Informasi</option>
          <option value="Teknik Komputer">Teknik Komputer</option>
          <option value="Manajemen">Manajemen</option>
          <option value="Akuntansi">Akuntansi</option>
        </select>
      </div>

      <fieldset>
        <legend class="field-label">Gender</legend>
        <div class="radio-group">
          <label class="radio-option" for="laki-laki">
            <input
              type="radio"
              id="laki-laki"
              name="gender"
              value="Laki-laki"
              required
            />
            Laki-laki
          </label>
          <label class="radio-option" for="perempuan">
            <input
              type="radio"
              id="perempuan"
              name="gender"
              value="Perempuan"
            />
            Perempuan
          </label>
        </div>
      </fieldset>

      <div class="button-group">
        <button type="submit" class="btn-submit">Submit</button>
        <button type="reset" class="btn-reset">Reset</button>
      </div>
    </form>
  </div>
</body>
</html>