<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analisis Penyakit Kulit</title>
    <link rel="stylesheet" href="static/style.css?v=2000">
</head>
<body>

<div class="container">
    <h2>Mulai Analisis Kulit Anda</h2>

    <?php if (isset($_GET['error'])): ?>
        <div class="message error"><?php echo htmlspecialchars($_GET['error']); ?></div>
    <?php endif; ?>

    <div class="content-box">
        <form action="process_upload.php" method="post" enctype="multipart/form-data" class="upload-form">

            <div id="image-preview-box" class="image-preview" style="display:none;">
                <img id="image-preview-img" src="#" alt="preview">
                <span id="image-preview-name"></span>
            </div>

            <div id="upload-options" class="upload-options">

                <label for="upload-photo" class="upload-box">
                    <span class="icon">&#128228;</span>
                    <strong>Unggah Foto</strong>
                    <span>Dari galeri Anda</span>
                    <input type="file" name="skin_image" id="upload-photo" accept="image/*" style="display:none;">
                </label>

                <button type="button" id="open-camera-btn" class="upload-box">
                    <span class="icon">📸</span>
                    <strong>Ambil Foto</strong>
                    <span>Gunakan kamera Anda</span>
                </button>
            </div>

            <button type="submit" id="analyze-button" class="btn-primary" disabled>Analisis Gambar</button>
        </form>

        <div class="illustration-col">
            <img src="static/images/skintest.png" alt="Ilustrasi analisis kulit"
                 style="width:350px;heights:350px;object-fit:cover;">
        </div>
    </div>

    <div class="best-results">
        <strong>Untuk hasil terbaik:</strong>
        <ul>
            <li>Gunakan pencahayaan yang baik.</li>
            <li>Ambil foto area kulit dengan fokus jelas.</li>
            <li>Hindari foto blur atau gelap.</li>
        </ul>
    </div>
</div>

<div id="camera-modal" class="camera-modal">
    <div class="camera-box">
        <video id="camera-stream" autoplay playsinline></video>

        <div class="camera-actions">
            <button id="capture-btn" class="btn-primary">Ambil Foto</button>
            <button id="close-camera" class="btn-secondary">Tutup</button>
        </div>

        <canvas id="camera-canvas" style="display:none;"></canvas>
    </div>
</div>

<script src="static/script.js?v=2.0"></script>

</body>
</html>
