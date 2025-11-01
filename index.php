<?php
require __DIR__ . '/vendor/autoload.php';

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;

$qrSvg = '';
$filename = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate'])) {
    $text = trim($_POST['text'] ?? '');
    $width = intval($_POST['width'] ?? 300);
    $height = intval($_POST['height'] ?? 300);
    $filename = preg_replace('/[^a-zA-Z0-9_-]/', '_', $_POST['filename'] ?? 'my_qr_code');

    if ($text !== '' && $width > 0 && $height > 0) {
        $size = max($width, $height);

        $qrCode = new QrCode(
            data: $text,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: $size,
            margin: 10
        );

        $writer = new SvgWriter();
        $result = $writer->write($qrCode);
        $qrSvg = $result->getString();

        file_put_contents(__DIR__ . "/qrcodes/{$filename}.svg", $qrSvg);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Code Generator</title>
    <style>
        body {
            background: linear-gradient(135deg, #f0f4ff, #ffffff);
            font-family: 'Poppins', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
        }
        .main-wrapper {
            background: #ffffff;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            display: flex;
            /*flex-wrap: wrap;*/
            /*max-width: 850px;*/
            width: 100%;
            /*overflow: hidden;*/
            margin: auto 10%;
        }
        .form-section, .preview-section {
            flex: 1;
            min-width: 350px;
            padding: 2rem 2.5rem;
        }
        .form-section {
            background: #f9fafe;
        }
        .preview-section {
            background: #ffffff;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        h2 {
            color: #222;
            font-size: 1.8rem;
            margin-bottom: 1.2rem;
            text-align: center;
        }
        input[type="text"], input[type="number"] {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #d0d4dd;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.2s ease;
        }
        input:focus {
            border-color: #007bff;
            outline: none;
            box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
        }
        .btn-group {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            margin-top: 1rem;
        }
        button {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-weight: 500;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
        }
        
         .reset {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 8px;
            color: #fff;
            font-weight: 500;
            font-size: 15px;
            cursor: pointer;
            transition: 0.3s;
            text-decoration:none;
            text-align:center;
        }
        button.generate {
            background: #007bff;
        }
        button.generate:hover {
            background: #0056b3;
        }
        a.reset {
            background: #dc3545;
        }
        a.reset:hover {
            background: #b02a37;
        }
        .qr-box {
            background: #f7f9fc;
            border: 1px solid #e3e6ed;
            border-radius: 12px;
            padding: 20px;
            width: 80%;
            margin: 20px auto 10px;
        }
        .qr-box svg {
            width: 100%;
            height: auto;
        }
        a.download-btn {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 18px;
            background: #28a745;
            color: #fff;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.3s;
            
        }
        a.download-btn:hover {
            background: #1e7e34;
        }
        footer {
            text-align: center;
            color: #888;
            font-size: 12px;
            margin-top: 25px;
            width: 100%;
        }
        @media (max-width: 768px) {
            .main-wrapper {
                flex-direction: column;
            }
            .preview-section {
                padding-top: 0;
            }
        }
    </style>
</head>
<body>
    <div class="main-wrapper">
        <div class="form-section">
            <h2>QR Code Generator</h2>
            <form method="post">
                <input type="text" name="text" placeholder="Enter text or URL" required>
                <input type="number" name="width" placeholder="Width (px)" min="100" required>
                <input type="number" name="height" placeholder="Height (px)" min="100" required>
                <input type="text" name="filename" placeholder="Enter file name (without .svg)">
                <div class="btn-group">
                    <button type="submit" name="generate" class="generate">Generate</button>
                    <a href="https://armssfa.com/qrcode_maker/" class="reset">Reset</a>
                </div>
            </form>
        </div>

        <div class="preview-section">
            <?php if ($qrSvg): ?>
                <div class="qr-box">
                    <?= $qrSvg ?>
                </div>
                <a class="download-btn" href="<?= htmlspecialchars($filename) ?>.svg" download>Download SVG</a>
            <?php else: ?>
                <p style="color:#666;">Your generated QR code will appear here</p>
            <?php endif; ?>
        </div>
    </div>

   
</body>
</html>
