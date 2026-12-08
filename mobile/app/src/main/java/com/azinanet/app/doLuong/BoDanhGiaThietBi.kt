package com.azinanet.app.doLuong

import android.content.Context
import android.net.ConnectivityManager
import android.net.NetworkCapabilities
import android.net.wifi.WifiManager
import android.os.Build
import android.os.PowerManager
import org.json.JSONObject

/**
 * Bo DANH GIA THIET BI DAU CUOI (chinh dien thoai dang do):
 * kha nang Wi-Fi (link speed, chuan, ho tro 5GHz), VPN, tiet kiem pin, model may.
 * Day la du lieu de chan doan lop "thiet bi dau cuoi".
 */
class BoDanhGiaThietBi : CongDoLuong {
    override fun tenPhan(): String = "thiet_bi"

    override suspend fun `do`(boiCanh: BoiCanhDo): JSONObject {
        val ctx = boiCanh.context.applicationContext
        val wifi = ctx.getSystemService(Context.WIFI_SERVICE) as WifiManager
        @Suppress("DEPRECATION")
        val info = wifi.connectionInfo

        val cm = ctx.getSystemService(Context.CONNECTIVITY_SERVICE) as ConnectivityManager
        val caps = cm.getNetworkCapabilities(cm.activeNetwork)
        val vpn = caps?.hasTransport(NetworkCapabilities.TRANSPORT_VPN) == true
        val pm = ctx.getSystemService(Context.POWER_SERVICE) as PowerManager

        val thietBi = JSONObject()
        if (info != null) {
            thietBi.put("link_speed_mbps", info.linkSpeed)
            if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.Q) {
                thietBi.put("tx_link_speed_mbps", info.txLinkSpeedMbps)
            }
            if (Build.VERSION.SDK_INT >= Build.VERSION_CODES.R) {
                thietBi.put("wifi_standard", info.wifiStandard)
            }
            thietBi.put("rssi_dbm", info.rssi)
        }
        @Suppress("DEPRECATION")
        thietBi.put("ho_tro_5ghz", wifi.is5GHzBandSupported)
        thietBi.put("vpn_dang_bat", vpn)
        thietBi.put("tiet_kiem_pin", pm.isPowerSaveMode)
        thietBi.put("model", "${Build.MANUFACTURER} ${Build.MODEL}")
        thietBi.put("android", Build.VERSION.RELEASE ?: "")

        boiCanh.ghiLog(
            "THIET-BI",
            "${thietBi.optString("model")}, link ${thietBi.optInt("link_speed_mbps")} Mbps, " +
                "5GHz: ${if (thietBi.optBoolean("ho_tro_5ghz")) "có" else "không"}, " +
                "VPN: ${if (vpn) "bật" else "tắt"}, tiết kiệm pin: ${if (pm.isPowerSaveMode) "bật" else "tắt"}",
        )
        val ketQua = JSONObject()
        ketQua.put("thiet_bi_dau_cuoi", thietBi)
        return ketQua
    }
}
