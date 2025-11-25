<?php
// config/fonnte.php - CORRECTED VERSION

class FonteWA {
    private $api_key;
    private $api_url = 'https://api.fonnte.com/send';
    

    public function __construct() {
        // 🔑 GANTI DENGAN API KEY FONNTE ANDA
        $this->api_key = 'vD6aZ5vxJ9ty1uRZCGXMhrHQ931TiHTpdJ5CeE9TZKt1'; // Lengkapi dengan API key asli Anda
    }
    
    /**
     * Send WhatsApp message via Fonnte
     */
    public function sendMessage($to, $message) {
        // Format dan validasi nomor
        $to = $this->formatPhone($to);
        if (!$to) {
            $this->logMessage($to, $message, 400, "INVALID_PHONE");
            return false;
        }
        
        // Data untuk Fonnte API
        $data = [
            'target' => $to,
            'message' => $message,
            'countryCode' => '62' // Indonesia
        ];
        
        $result = $this->makeRequest($data);
        
        if ($result['success']) {
            $this->logMessage($to, $message, $result['http_code'], $result['response']);
            return true;
        }
        
        $this->logMessage($to, $message, $result['http_code'], $result['response'], $result['error']);
        return false;
    }
    
    /**
     * Send message with image
     */
    public function sendImage($to, $message, $image_url) {
        $to = $this->formatPhone($to);
        if (!$to) return false;
        
        $data = [
            'target' => $to,
            'message' => $message,
            'url' => $image_url,
            'countryCode' => '62'
        ];
        
        $result = $this->makeRequest($data);
        return $result['success'];
    }
    
    /**
     * Make HTTP request to Fonnte API
     */
    private function makeRequest($data) {
        $curl = curl_init();
        
        curl_setopt_array($curl, [
            CURLOPT_URL => $this->api_url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Authorization: ' . $this->api_key,
                'Content-Type: application/json'
            ],
        ]);
        
        $response = curl_exec($curl);
        $http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        $error = curl_error($curl);
        
        curl_close($curl);
        
        // Parse response
        $response_data = json_decode($response, true);
        
        // Check if successful
        $success = ($http_code == 200) && 
                   isset($response_data['status']) && 
                   $response_data['status'] == true;
        
        return [
            'success' => $success,
            'http_code' => $http_code,
            'response' => $response,
            'error' => $error ?: ($response_data['reason'] ?? 'Unknown error')
        ];
    }
    
    /**
     * Format nomor telepon ke format internasional
     */
    public function formatPhone($phone) {
        // Hapus semua karakter non-numeric
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Konversi ke format 62xxx
        if (substr($phone, 0, 2) == '08') {
            $phone = '62' . substr($phone, 1);
        } elseif (substr($phone, 0, 1) == '8') {
            $phone = '62' . $phone;
        } elseif (substr($phone, 0, 3) == '+62') {
            $phone = substr($phone, 1);
        } elseif (substr($phone, 0, 1) == '0') {
            $phone = '62' . substr($phone, 1);
        }
        
        // Validasi panjang nomor
        if (strlen($phone) < 11 || strlen($phone) > 15) {
            error_log("Invalid phone length: $phone");
            return false;
        }
        
        // Validasi format Indonesia
        if (!preg_match('/^62[0-9]{9,13}$/', $phone)) {
            error_log("Invalid phone format: $phone");
            return false;
        }
        
        return $phone;
    }
    
    /**
     * Logging untuk debugging
     */
    private function logMessage($to, $message, $http_code, $response, $error = null) {
        $log_data = [
            'timestamp' => date('Y-m-d H:i:s'),
            'to' => $to,
            'message_preview' => substr($message, 0, 100),
            'http_code' => $http_code,
            'response' => $response,
            'error' => $error
        ];
        
        $log_file = __DIR__ . '/../logs/wa_messages.log';
        
        // Buat folder logs jika belum ada
        $log_dir = dirname($log_file);
        if (!is_dir($log_dir)) {
            mkdir($log_dir, 0755, true);
        }
        
        file_put_contents($log_file, json_encode($log_data) . PHP_EOL, FILE_APPEND | LOCK_EX);
        
        error_log("FonteWA: to=$to, code=$http_code");
    }
    
    /**
     * Test koneksi ke Fonnte API
     */
    public function testConnection() {
        $test_number = '628123456789'; // Ganti dengan nomor test Anda
        
        $data = [
            'target' => $test_number,
            'message' => 'Test connection - ' . date('Y-m-d H:i:s'),
            'countryCode' => '62'
        ];
        
        $result = $this->makeRequest($data);
        
        return [
            'success' => $result['success'],
            'http_code' => $result['http_code'],
            'response' => json_decode($result['response'], true),
            'error' => $result['error']
        ];
    }
    
    /**
     * Check device status
     */
    public function checkDevice() {
        $curl = curl_init();
        
        curl_setopt_array($curl, [
            CURLOPT_URL => 'https://api.fonnte.com/device',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 10,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => [
                'Authorization: ' . $this->api_key
            ],
        ]);
        
        $response = curl_exec($curl);
        curl_close($curl);
        
        return json_decode($response, true);
    }
    
    /**
     * Get admin WhatsApp number dari database
     */
    public function getAdminNumber() {
        include_once 'koneksi.php';
        global $koneksi;
        
        $query = "SELECT config_value FROM config WHERE config_key = 'admin_wa_number'";
        $result = mysqli_query($koneksi, $query);
        
        if ($result && mysqli_num_rows($result) > 0) {
            $row = mysqli_fetch_assoc($result);
            return $this->formatPhone($row['config_value']);
        }
        
        return '6281234567890'; // Default fallback
    }
}
?>