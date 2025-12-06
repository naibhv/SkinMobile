<?php
$disease_name_from_ai = isset($_GET['disease']) ? htmlspecialchars($_GET['disease']) : "Unknown";

$image_path = isset($_GET['image']) ? htmlspecialchars($_GET['image']) : null;

$disease_file_map = [
    "Eczema" => "Eczema.json",
    "Warts, Molluscum and other Viral Infections" => "Warts_Molluscum.json",
    "Melanoma" => "Melanoma.json",
    "Atopic Dermatitis" => "Atopic_Dermatitis.json",
    "Basal Cell Carcinoma (BCC)" => "BCC.json",
    "Melanocytic Nevi (NV)" => "Melanocytic_Nevi.json",
    "Benign Keratosis-like Lesions (BKL)" => "BKL.json",
    "Psoriasis, Lichen Planus and related diseases" => "Psoriasis.json",
    "Seborrheic Keratoses and other Benign Tumors" => "Tumor_Jinak.json",
    "Tinea Ringworm, Candidiasis and other Fungal Infections" => "Infeksi_Jamur.json"
];

if (isset($disease_file_map[$disease_name_from_ai])) {
    $file_to_load = $disease_file_map[$disease_name_from_ai];
} else {
    $file_to_load = "Datagatau.json";
    $disease_name_from_ai = "Unknown Condition";
}

$file_path = __DIR__ . "/disease_data/" . $file_to_load;
$current_disease = [];
$json_error_message = "";

$default_data = [
    "description" => "Deskripsi tidak ditemukan.",
    "treatment" => ["Silakan konsultasi dengan dokter kulit."]
];

if (file_exists($file_path)) {
    $json_data = file_get_contents($file_path);
    $decoded_data = json_decode($json_data, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        $json_error_message = "⚠ JSON Error: " . json_last_error_msg() . " pada file " . basename($file_path);
        $current_disease = $default_data;
    } else {
        $current_disease = array_merge($default_data, $decoded_data);
    }
} else {
    $json_error_message = "⚠ File data penyakit tidak ditemukan: " . basename($file_path);
    $current_disease = $default_data;
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Analisis Kulit Anda</title>
    <link rel="stylesheet" href="static/style.css">
</head>
<body>
    <div class="container">
        <h2>Hasil Analisis Kulit Anda</h2>
        
        <div class="content-box result-box">
            <div class="result-image-col">
                <?php if ($image_path && file_exists($image_path)): ?>
                    <img src="<?php echo $image_path; ?>" alt="Gambar Analisis" style="width: 100%; height: 300px; object-fit: cover; border-radius: 10px; border: 2px solid #ccc;">
                <?php else: ?>
                    <div class="placeholder-img" style="width: 300px; height: 300px; font-size: 0.9rem; padding: 15px; box-sizing: border-box;">
                <?php endif; ?>
                <a href="index.php" class="btn-secondary" style="display:block; margin-top:15px;">Mulai Analisis Baru &rarr;</a>
            </div>
            
            <div class="result-details-col">
                <div class="result-card">
                    <label>Kondisi Terdeteksi</label>
                    <h3><?php echo $disease_name_from_ai; ?></h3>

                    <label>Deskripsi</label>
                    <p><?php echo htmlspecialchars($current_disease['description']); ?></p>

                    <label>Perawatan yang Disarankan</label>
                    <ul>
                        <?php foreach ($current_disease['treatment'] as $step): ?>
                            <li><?php echo htmlspecialchars($step); ?></li>
                        <?php endforeach; ?>
                    </ul>

                    <?php if ($json_error_message): ?>
                        <p style="color: red; margin-top: 15px; font-weight: bold;">
                            <?php echo htmlspecialchars($json_error_message); ?>
                        </p>
                    <?php endif; ?>

                    <p class="disclaimer"><strong>PENTING:</strong> Untuk evaluasi yang lebih akurat dan perawatan yang sesuai, disarankan melakukan konsultasi langsung dengan dokter kulit (dermatolog).</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>