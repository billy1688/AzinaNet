package com.azinanet.app.doLuong

import android.content.Context
import android.net.wifi.WifiManager
import com.azinanet.app.util.WifiUtil
import kotlinx.coroutines.delay
import org.json.JSONArray
import org.json.JSONObject

/**
 * Bo do WI-FI: mang dang noi (SSID/BSSID/bang/kenh/RSSI/link speed)
 * + quet mang hang xom. Bi Android gioi han tan suat quet (scan throttling):
 * startScan that bai thi dung ket qua quet gan nhat trong cache va ghi chu vao log.
 */
class BoDoWifi : CongDoLuong {
    override fun tenPhan(): String = "wifi"

    override suspend fun `do`(boiCanh: BoiCanhDo): JSONObject {
        val wifi = boiCanh.context.applicationContext
            .getSystemService(Context.WIFI_SERVICE) as WifiManager
        @Suppress("DEPRECATION")
        val info = wifi.connectionInfo ?: throw IllegalStateException("Chưa kết nối Wi-Fi")
        val ssid = info.ssid?.trim('"')?.takeIf { it.isNotEmpty() && it != "<unknown ssid>" }
            ?: throw IllegalStateException("Không đọc được tên Wi-Fi (thiếu quyền vị trí?)")
        val tanSo = info.frequency
        val ketQua = JSONObject()
        ketQua.put("ssid", ssid)
        info.bssid?.let { ketQua.put("bssid", it) }
        ketQua.put("bang_tan", WifiUtil.bangTan(tanSo))
        ketQua.put("kenh", WifiUtil.kenhTuTanSo(tanSo))
        ketQua.put("cuong_do_song_dbm", info.rssi)
        ketQua.put("link_speed_mbps", info.linkSpeed)
        boiCanh.ghiLog("WIFI", "Đang nối $ssid, ${WifiUtil.bangTan(tanSo)} kênh ${WifiUtil.kenhTuTanSo(tanSo)}, sóng ${info.rssi} dBm, link ${info.linkSpeed} Mbps")

        // Quet mang hang xom
        @Suppress("DEPRECATION")
        val batDauQuet = wifi.startScan()
        if (batDauQuet) {
            delay(2600)
            boiCanh.ghiLog("WIFI", "Đã quét mạng hàng xóm")
        } else {
            boiCanh.ghiLog("WIFI", "Android chặn quét mới (scan throttling) — dùng kết quả quét gần nhất")
        }
        @Suppress("DEPRECATION")
        val ketQuaQuet = wifi.scanResults ?: emptyList()
        val mangHangXom = JSONArray()
        for (ap in ketQuaQuet) {
            if (ap.BSSID == info.bssid) continue
            val obj = JSONObject()
            obj.put("ssid", ap.SSID ?: "")
            obj.put("bssid", ap.BSSID)
            obj.put("bang_tan", WifiUtil.bangTan(ap.frequency))
            obj.put("kenh", WifiUtil.kenhTuTanSo(ap.frequency))
            obj.put("cuong_do_song_dbm", ap.level)
            mangHangXom.put(obj)
        }
        ketQua.put("mang_hang_xom", mangHangXom)
        boiCanh.ghiLog("WIFI", "Thấy ${mangHangXom.length()} mạng hàng xóm")
        return ketQua
    }
}
