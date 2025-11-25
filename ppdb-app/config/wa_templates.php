<?php
// config/wa_templates.php

class WATemplates {
    
    /**
     * Template untuk notifikasi upload bukti pembayaran ke admin
     */
    public static function uploadNotificationToAdmin($nama_siswa, $nisn) {
        return "🔔 *NOTIFIKASI BUKTI PEMBAYARAN BARU*

📝 *Data Siswa:*
• Nama: $nama_siswa
• NISN: $nisn
• Waktu: " . date('d/m/Y H:i') . "

💡 *Tindakan:*
Silakan verifikasi bukti pembayaran melalui admin panel:
http://your-domain.com/admin.php

_Sistem PPDB Online_";
    }
    
    /**
     * Template untuk notifikasi status approved ke siswa
     */
    public static function statusApprovedToSiswa($nama_siswa) {
        return "🎉 *PEMBAYARAN ANDA TELAH DISETUJUI*

Halo $nama_siswa,

✅ *Status Pembayaran:* LUNAS
📅 *Tanggal Verifikasi:* " . date('d/m/Y H:i') . "

Selamat! Pembayaran Anda telah diverifikasi dan dinyatakan *LUNAS*. Silakan tunggu informasi selanjutnya mengenai proses PPDB.

Terima kasih,
_Panitia PPDB_";
    }
    
    /**
     * Template untuk notifikasi status rejected ke siswa
     */
    public static function statusRejectedToSiswa($nama_siswa) {
        return "❌ *PERBAIKI BUKTI PEMBAYARAN*

Halo $nama_siswa,

⚠️ *Status Pembayaran:* DITOLAK
📅 *Tanggal Verifikasi:* " . date('d/m/Y H:i') . "

Bukti pembayaran Anda perlu diperbaiki. Silakan upload ulang bukti pembayaran yang lebih jelas melalui dashboard siswa.

Alasan penolakan: Bukti tidak jelas/tidak valid

Terima kasih,
_Panitia PPDB_";
    }
    
    /**
     * Template untuk notifikasi upload berhasil ke siswa
     */
    public static function uploadSuccessToSiswa($nama_siswa) {
        return "📤 *BUKTI PEMBAYARAN BERHASIL DIUPLOAD*

Halo $nama_siswa,

✅ Bukti pembayaran Anda telah berhasil diupload.
⏳ Status: *Menunggu Verifikasi*

Kami akan memverifikasi bukti pembayaran Anda dalam 1x24 jam. Silakan pantau status melalui dashboard siswa.

Terima kasih,
_Panitia PPDB_";
    }
}
?>