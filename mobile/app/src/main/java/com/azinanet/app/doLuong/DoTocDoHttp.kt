package com.azinanet.app.doLuong

import com.azinanet.app.util.CongCu
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext
import java.net.HttpURLConnection
import java.net.URL

/** Do toc do HTTP dung chung cho BoDoTocDo (Internet) va BoDoTocDoLAN (may chu). */
object DoTocDoHttp {

    /** Tai xuong, tra Mbps tinh tu byte that / thoi gian that. */
    suspend fun taiXuong(url: String, apiKey: String? = null, hanMs: Long = 30_000): Double =
        withContext(Dispatchers.IO) {
            val conn = URL(url).openConnection() as HttpURLConnection
            conn.connectTimeout = 8_000
            conn.readTimeout = 30_000
            if (!apiKey.isNullOrEmpty()) conn.setRequestProperty("X-Api-Key", apiKey)
            conn.connect()
            if (conn.responseCode !in 200..299) throw IllegalStateException("HTTP ${conn.responseCode} khi tải xuống")
            var tongByte = 0L
            val batDau = System.nanoTime()
            val dem = ByteArray(64 * 1024)
            conn.inputStream.use { input ->
                while (true) {
                    val doc = input.read(dem)
                    if (doc < 0) break
                    tongByte += doc
                    if ((System.nanoTime() - batDau) / 1_000_000 > hanMs) break
                }
            }
            val giay = (System.nanoTime() - batDau) / 1e9
            conn.disconnect()
            if (tongByte == 0L || giay <= 0) throw IllegalStateException("Không nhận được dữ liệu tải xuống")
            CongCu.lamTron2(tongByte * 8.0 / giay / 1_000_000.0)
        }

    /** Tai len POST, tra Mbps. */
    suspend fun taiLen(url: String, soByte: Int, apiKey: String? = null): Double =
        withContext(Dispatchers.IO) {
            val duLieu = ByteArray(soByte) { (it % 251).toByte() }
            val conn = URL(url).openConnection() as HttpURLConnection
            conn.requestMethod = "POST"
            conn.doOutput = true
            conn.connectTimeout = 8_000
            conn.readTimeout = 30_000
            conn.setRequestProperty("Content-Type", "application/octet-stream")
            if (!apiKey.isNullOrEmpty()) conn.setRequestProperty("X-Api-Key", apiKey)
            conn.setFixedLengthStreamingMode(soByte)
            val batDau = System.nanoTime()
            conn.outputStream.use { it.write(duLieu) }
            val ma = conn.responseCode
            val giay = (System.nanoTime() - batDau) / 1e9
            conn.disconnect()
            if (ma !in 200..299) throw IllegalStateException("HTTP $ma khi tải lên")
            CongCu.lamTron2(soByte * 8.0 / giay / 1_000_000.0)
        }
}
