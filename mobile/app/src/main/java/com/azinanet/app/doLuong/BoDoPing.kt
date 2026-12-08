package com.azinanet.app.doLuong

import android.content.Context
import android.net.wifi.WifiManager
import com.azinanet.app.util.CongCu
import com.azinanet.app.util.ThongKePing
import com.azinanet.app.util.WifiUtil
import org.json.JSONArray
import org.json.JSONObject

/**
 * Bo do PING GATEWAY: lay mau ping toi gateway theo giay trong suot phien do
 * (xuong song cua viec cham diem on dinh).
 * Tra ve phan "mau_do" + tom tat ping trong nha cua payload.
 * (Ping Internet la bo do rieng BoDoPingInternet o nhom duong truyen ngoai.)
 */
class BoDoPing : CongDoLuong {
    override fun tenPhan(): String = "ping"

    override suspend fun `do`(boiCanh: BoiCanhDo): JSONObject {
        val wifi = boiCanh.context.applicationContext
            .getSystemService(Context.WIFI_SERVICE) as WifiManager
        @Suppress("DEPRECATION")
        val gatewayInt = wifi.dhcpInfo.gateway
        if (gatewayInt == 0) throw IllegalStateException("Chưa kết nối Wi-Fi (không có gateway)")
        val gateway = WifiUtil.ipTuInt(gatewayInt)
        boiCanh.ghiLog("PING", "Ping gateway $gateway x${boiCanh.thoiLuongGiay} mau (1 giay/mau)")

        val batDau = System.currentTimeMillis()
        val cacDong = PhanTichPing.chayPing(gateway, boiCanh.thoiLuongGiay, khoangGiay = 1, choMoiGoiGiay = 1)
        val mau = PhanTichPing.ghepMau(cacDong, boiCanh.thoiLuongGiay)
        val thongKe = ThongKePing.tinh(mau.map { it.ms }, mau.size)

        val mangMau = JSONArray()
        mau.forEachIndexed { i, m ->
            val obj = JSONObject()
            obj.put("thoi_diem", CongCu.dinhDangThoiDiem(batDau + i * 1000L))
            if (m.ms != null) obj.put("ping_ms", CongCu.lamTron2(m.ms)) else obj.put("ping_ms", JSONObject.NULL)
            obj.put("mat_goi", m.ms == null)
            mangMau.put(obj)
        }

        boiCanh.ghiLog(
            "PING",
            "Gateway TB ${thongKe.trungBinh ?: "-"}ms, jitter ${thongKe.jitter ?: "-"}ms, mat goi ${thongKe.matGoiPhanTram}%",
        )
        val ketQua = JSONObject()
        ketQua.put("mau_do", mangMau)
        thongKe.trungBinh?.let { ketQua.put("ping_tb_ms", CongCu.lamTron2(it)) }
        thongKe.jitter?.let { ketQua.put("jitter_tb_ms", CongCu.lamTron2(it)) }
        ketQua.put("ti_le_mat_goi", thongKe.matGoiPhanTram)
        return ketQua
    }
}
