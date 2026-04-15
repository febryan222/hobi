<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Kontak Baru - HOBI Website</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: linear-gradient(135deg, #1E40AF 0%, #3B82F6 100%);
            padding: 30px 20px;
            text-align: center;
            color: white;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .content {
            padding: 30px;
        }
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        .info-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            border-left: 4px solid #3B82F6;
        }
        .info-label {
            font-weight: bold;
            color: #1E40AF;
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
        }
        .info-value {
            color: #333;
            font-size: 15px;
        }
        .message-box {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            margin-top: 20px;
        }
        .message-box h3 {
            color: #1E40AF;
            margin-top: 0;
            margin-bottom: 15px;
        }
        .message-content {
            white-space: pre-wrap;
            line-height: 1.8;
            color: #333;
        }
        .footer {
            background: #f8f9fa;
            padding: 20px;
            text-align: center;
            border-top: 1px solid #e5e7eb;
            font-size: 12px;
            color: #6b7280;
        }
        .logo {
            max-width: 150px;
            margin-bottom: 15px;
        }
        .timestamp {
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid #e5e7eb;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📨 Pesan Kontak Baru</h1>
            <p>HOBI Website Contact Form</p>
        </div>
        
        <div class="content">
            <div style="text-align: center; margin-bottom: 30px;">
                <h2 style="color: #1E40AF; margin-bottom: 10px;">Detail Pengirim</h2>
                <p style="color: #6b7280;">Pesan diterima dari formulir kontak website</p>
            </div>
            
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Nama Lengkap:</span>
                    <span class="info-value">{{ $data['name'] }}</span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Alamat Email:</span>
                    <span class="info-value">{{ $data['email'] }}</span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Nomor Telepon:</span>
                    <span class="info-value">{{ $data['phone'] ?? 'Tidak diisi' }}</span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Subjek Pesan:</span>
                    <span class="info-value">{{ $data['subject'] }}</span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">Dikirim Pada:</span>
                    <span class="info-value">{{ $current_time }} WIB</span>
                </div>
                
                <div class="info-item">
                    <span class="info-label">IP Address:</span>
                    <span class="info-value">{{ $data['ip_address'] }}</span>
                </div>
            </div>
            
            <div class="message-box">
                <h3>Isi Pesan:</h3>
                <div class="message-content">
                    {{ $data['message'] }}
                </div>
            </div>
            
            <div class="timestamp">
                Email ini dikirim secara otomatis dari sistem HOBI Website.<br>
                Jangan balas email ini. Untuk membalas pesan, gunakan alamat email: <strong>{{ $data['email'] }}</strong>
            </div>
        </div>
        
        <div class="footer">
            <p>© {{ date('Y') }} Himpunan Orkes Barisan Indonesia (HOBI)</p>
            <p>Jl. Merdeka No. 123, Jakarta Pusat | info@hobi.or.id</p>
            <p>Email ini bersifat rahasia dan hanya ditujukan untuk penerima yang dimaksud.</p>
        </div>
    </div>
</body>
</html>