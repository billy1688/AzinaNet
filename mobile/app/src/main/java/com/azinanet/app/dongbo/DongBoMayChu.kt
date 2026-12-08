package com.azinanet.app.dongbo

import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext
import org.json.JSONObject
import java.net.HttpURLConnection
import java.net.URL

/** Dong bo luot do ve may chu AzinaNet + cac tien ich kiem tra ket noi / nhan dien nha mang. */
object DongBoMayChu {

    /** Kiem tra may chu song: GET /api/v1/ping-health (khong can khoa). */
    suspend fun kiemTraKetNoi(serverUrl: String): Boolean = withContext(Dispatchers.IO) {
        try {
            val goc = serverUrl.trim().trimEnd('/')
            if (goc.isEmpty()) return@withContext false
            val conn = URL("$goc/api/v1/ping-health").openConnection() as HttpURLConnection
            conn.connectTimeout = 6_000
            conn.readTimeout = 6_000
            val ma = conn.responseCode
            val than = try {
                conn.inputStream.bufferedReader().readText()
            } catch (e: Exception) {
                ""
            }
            conn.disconnect()
            ma in 200..299 && than.contains("\"ok\"")
        } catch (e: Exception) {
            false
        }
    }

    /** Gui 1 luot do: POST /api/v1/luot-do kem X-Api-Key. True neu may chu nhan (2xx). */
    suspend fun guiLuotDo(serverUrl: String, apiKey: String, payloadJson: String): Boolean =
        withContext(Dispatchers.IO) {
            try {
                val goc = serverUrl.trim().trimEnd('/')
                val conn = URL("$goc/api/v1/luot-do").openConnection() as HttpURLConnection
                conn.requestMethod = "POST"
                conn.doOutput = true
                conn.connectTimeout = 10_000
                conn.readTimeout = 20_000
                conn.setRequestProperty("Content-Type", "application/json")
                if (apiKey.isNotEmpty()) conn.setRequestProperty("X-Api-Key", apiKey)
                conn.outputStream.use { it.write(payloadJson.toByteArray(Charsets.UTF_8)) }
                val ma = conn.responseCode
                conn.disconnect()
                ma in 200..299
            } catch (e: Exception) {
                false
            }
        }

    /**
     * Tu nhan dien nha mang qua IP cong cong (ipinfo.io): tra (tenNhaMang, ipCongCong).
     * Loi thi tra (null, null) — khong lam hong phien do.
     */
    suspend fun phatHienNhaMang(): Pair<String?, String?> = withContext(Dispatchers.IO) {
        try {
            val conn = URL("https://ipinfo.io/json").openConnection() as HttpURLConnection
            conn.connectTimeout = 6_000
            conn.readTimeout = 6_000
            val than = conn.inputStream.bufferedReader().readText()
            conn.disconnect()
            val json = JSONObject(than)
            json.optString("org").ifBlank { null } to json.optString("ip").ifBlank { null }
        } catch (e: Exception) {
            null to null
        }
    }
}
