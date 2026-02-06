<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"/>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"/>
    <title>Tambah Film Baru</title>
    <style>
        :root {
            --primary-color: #343a40;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 40px 20px;
        }
        
        .form-container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            animation: slideUp 0.5s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .form-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #495057 100%);
            color: white;
            padding: 35px 40px;
        }
        
        .form-header h2 {
            font-size: 1.8rem;
            font-weight: 700;
        }
        
        .form-header p {
            font-size: 0.95rem;
            opacity: 0.95;
        }
        
        .form-body {
            padding: 40px;
        }
        
        .form-label {
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 12px;
            font-size: 0.95rem;
            letter-spacing: 0.5px;
        }
        
        .form-control {
            border: 2px solid #e9ecef;
            border-radius: 10px;
            padding: 13px 15px;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            background-color: #f8f9fa;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            background-color: white;
            box-shadow: 0 0 0 0.25rem rgba(52, 58, 64, 0.25);
        }
        
        .form-control::placeholder {
            color: #bdc3c7;
        }
        
        .btn-submit {
            background: linear-gradient(135deg, var(--primary-color) 0%, #495057 100%);
            border: none;
            color: white;
            padding: 15px 30px;
            font-weight: 700;
            border-radius: 10px;
            transition: all 0.3s ease;
            width: 100%;
            font-size: 1rem;
            letter-spacing: 0.5px;
            cursor: pointer;
        }
        
        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(52, 58, 64, 0.4);
        }
        
        .btn-back {
            background: #ecf0f1;
            border: 2px solid #bdc3c7;
            color: var(--primary-color);
            padding: 13px 30px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            width: 100%;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
        }
        
        .btn-back:hover {
            background: #bdc3c7;
            color: white;
            border-color: var(--primary-color);
            transform: translateY(-2px);
        }
        
        .file-upload-container {
            border: 3px dashed #dee2e6;
            border-radius: 15px;
            padding: 40px 25px;
            text-align: center;
            transition: all 0.3s ease;
            background: linear-gradient(135deg, #f8f9fa 0%, #f8f9fa 100%);
            cursor: pointer;
        }
        
        .file-upload-container:hover {
            border-color: var(--primary-color);
            background: linear-gradient(135deg, #e9ecef 0%, #e9ecef 100%);
            transform: scale(1.02);
        }
        
        .file-upload-label {
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            color: var(--primary-color);
            margin-bottom: 0;
        }
        
        .file-upload-icon {
            font-size: 3.5rem;
            color: var(--primary-color);
            margin-bottom: 15px;
            animation: float 3s ease-in-out infinite;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        
        .file-input {
            display: none;
        }
        
        .form-section {
            margin-bottom: 25px;
        }
        
        .section-title {
            font-size: 1.15rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 25px;
            padding-bottom: 12px;
            border-bottom: 3px solid rgba(52, 58, 64, 0.1);
            letter-spacing: 0.5px;
        }
        
        .form-section {
            margin-bottom: 35px;
        }
        
        .input-group-text {
            background-color: #f8f9fa;
            border: 2px solid #e9ecef;
            border-right: none;
            color: var(--primary-color);
            font-weight: 600;
        }
        
        .input-group .form-control {
            border-left: none;
        }
        
        .input-group .form-control:focus {
            border-left: none;
        }
        
        .form-text {
            font-size: 0.85rem;
            color: #7f8c8d;
            margin-top: 8px;
            font-weight: 500;
        }
        
        .form-row-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        
        @media (max-width: 768px) {
            .form-row-col {
                grid-template-columns: 1fr;
            }
        }
        
        .form-group-full {
            grid-column: 1 / -1;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-container">
            <div class="form-header">
                <h2 class="mb-0"><i class="fas fa-film me-2"></i>Tambah Film</h2>
                <p class="mb-0 mt-2">Isi form berikut untuk menambahkan film baru ke database</p>
            </div>
            
            <div class="form-body">
                <form action="film.php" method="POST" enctype="multipart/form-data">
                    <div class="form-section">
                        <h5 class="section-title"><i class="fas fa-image me-2"></i>Poster Film</h5>
                        <div class="file-upload-container">
                            <label for="poster" class="file-upload-label">
                                <i class="fas fa-cloud-upload-alt file-upload-icon"></i>
                                <span style="font-weight: 600; font-size: 1rem;">Klik atau Drag untuk memilih poster</span>
                                <span class="text-muted small mt-2" style="font-size: 0.85rem;">Format: JPG, PNG | Ukuran maksimal: 2MB</span>
                            </label>
                            <input type="file" name="poster" id="poster" class="file-input" accept="image/*" required>
                        </div>
                    </div>
                    
                    <div class="form-section">
                        <h5 class="section-title"><i class="fas fa-info-circle me-2"></i>Informasi Film</h5>
                        <div class="form-row-col">
                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul Film</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-heading"></i>
                                    </span>
                                    <input type="text" name="judul" id="judul" class="form-control" placeholder="Contoh: Inception" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="sutradara" class="form-label">Sutradara</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-user"></i>
                                    </span>
                                    <input type="text" name="sutradara" id="sutradara" class="form-control" placeholder="Nama sutradara" required>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="id_genre" class="form-label">Genre</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-tag"></i>
                                    </span>
                                    <select name="id_genre" id="id_genre" class="form-control" required>
                                        <option value="">Pilih Genre</option>
                                        <option value="Action">Action</option>
                                        <option value="Comedy">Comedy</option>
                                        <option value="Horror">Horror</option>
                                        <option value="Romance">Romance</option>
                                        <option value="Drama">Drama</option>
                                        <option value="Sci-Fi">Sci-Fi</option>
                                        <option value="Thriller">Thriller</option>
                                        <option value="Documentary">Documentary</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="durasi" class="form-label">Durasi</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-hourglass-end"></i>
                                    </span>
                                    <input type="number" name="durasi" id="durasi" class="form-control" placeholder="Durasi dalam menit" required>
                                    <span class="input-group-text" style="border-left: none; background: white;">menit</span>
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="tahun_rilis" class="form-label">Tahun Rilis</label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-calendar"></i>
                                    </span>
                                    <input type="number" name="tahun_rilis" id="tahun_rilis" class="form-control" placeholder="Contoh: 2024" min="1900" max="2099" required>
                                </div>
                            </div>
                            
                            <div class="mb-3 form-group-full">
                                <label for="deskripsi" class="form-label">Deskripsi Film</label>
                                <div class="input-group">
                                    <span class="input-group-text" style="border-radius: 10px 0 0 10px;">
                                        <i class="fas fa-pen"></i>
                                    </span>
                                    <textarea name="deskripsi" id="deskripsi" class="form-control" placeholder="Tuliskan sinopsis film..." style="border-radius: 0 10px 10px 0; resize: vertical; min-height: 100px;" required></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row" style="margin-top: 30px;">
                        <div class="col-12 mb-3">
                            <button type="submit" class="btn btn-submit">
                                <i class="fas fa-save me-2"></i>Simpan Film
                            </button>
                        </div>
                        <div class="col-12">
                            <a href="film.php" class="btn-back" style="text-decoration: none; color: inherit;">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js" integrity="sha384-IQsoLXl5PILFhosVNubq5LC7Qb9DXgDA9i+tQ8Zj3iwWAwPtgFTxbJ8NT4GN1R8p" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.min.js" integrity="sha384-cVKIPhGWiC2Al4u+LWgxfKTRIcfu0JTxR+EQDz/bgldoEyl4H0zUF0QKbrJ0EcQF" crossorigin="anonymous"></script>
</body>
</html>