package com.azinanet.app.doLuong

import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext
import org.json.JSONObject
import java.net.HttpURLConnection
import java.net.URL

/**
 * Bo do TOC DO NOI BO toi endpoint may chu AzinaNet trong LAN/Tailscale
 * (GET /api/v1/speedtest/ping | /down, POST /up, kem X-Api-Key).
 * Tach toc do Wi-Fi/LAN khoi toc do Internet.
 * Chua cau hinh may chu, may chu khong toi duoc, hoac may chu chua co endpoint
 * thi phan nay TU BO QUA (tra ve co "bo_qua") — khong lam loi phien do.
 */
class BoDoTocDoLAN : CongDoLuong {
    override fun tenPhan(): String = "toc_do_lan"

    override suspend fun `do`(boiCanh: BoiCanhDo): JSONObject {
        val ketQua = JSONObject()
        if (boiCanh.serverUrl.isBlank()) {
            ketQua.put("bo_qua", true)
            ketQua.put("ly_do", "Chưa cấu hình máy chủ")
            boiCanh.ghiLog("TOC-DO-LAN", "Bỏ qua: chưa cấu hình máy chủ")
            return ketQua
        }
        val goc = boiCanh.serverUrl.trimEnd('/')
        return try {
            // Kiem tra endpoint co ton tai khong bang ping cua chinh endpoint do
            val maPing = withContext(Dispatchers.IO) {
                val conn = URL("$goc/api/v1/speedtest/ping").openConnection() as HttpURLConnection
                conn.connectTimeout = 5_000
                conn.readTimeout = 5_000
                if (boiCanh.apiKey.isNotEmpty()) conn.setRequestProperty("X-Api-Key", boiCanh.apiKey)
                val ma = conn.responseCode
                conn.disconnect()
                ma
            }
            if (maPing !in 200..299) throw IllegalStateException("Endpoint đo LAN trả HTTP $maPing")
            boiCanh.ghiLog("TOC-DO-LAN", "Đo tốc độ nội bộ tới $goc ...")
            val xuong = DoTocDoHttp.taiXuong("$goc/api/v1/speedtest/down?bytes=8000000", boiCanh.apiKey.ifEmpty { null }, 20_000)
            val len = DoTocDoHttp.taiLen("$goc/api/v1/speedtest/up", 4_000_000, boiCanh.apiKey.ifEmpty { null })
            ketQua.put("toc_do_lan_xuong_mbps", xuong)
            ketQua.put("toc_do_lan_len_mbps", len)
            boiCanh.ghiLog("TOC-DO-LAN", "Nội bộ: xuống $xuong Mbps, lên $len Mbps")
            ketQua
        } catch (e: Exception) {
            ketQua.put("bo_qua", true)
            ketQua.put("ly_do", e.message ?: "Không tới được máy chủ")
            boiCanh.ghiLog("TOC-DO-LAN", "Bỏ qua: ${e.message}")
            ketQua
        }
    }
}
