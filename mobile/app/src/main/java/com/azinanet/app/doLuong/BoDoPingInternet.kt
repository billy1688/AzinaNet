package com.azinanet.app.doLuong

import com.azinanet.app.util.CongCu
import com.azinanet.app.util.ThongKePing
import org.json.JSONObject

/**
 * Bo do PING INTERNET: ping 1.1.1.1 x5 — thuoc nhom duong truyen ngoai,
 * dung de doi chieu voi ping gateway (trong nha) khi chan doan nha mang.
 */
class BoDoPingInternet : CongDoLuong {
    override fun tenPhan(): String = "ping_internet"

    override suspend fun `do`(boiCanh: BoiCanhDo): JSONObject {
        val cacDong = PhanTichPing.chayPing("1.1.1.1", 5, khoangGiay = 1, choMoiGoiGiay = 2)
        val mau = PhanTichPing.ghepMau(cacDong, 5)
        val thongKe = ThongKePing.tinh(mau.map { it.ms }, mau.size)
        val tb = thongKe.trungBinh ?: throw IllegalStateException("Không ping được ra Internet")
        boiCanh.ghiLog("PING-NET", "Ping 1.1.1.1 TB ${CongCu.lamTron2(tb)}ms, mất gói ${thongKe.matGoiPhanTram}%")
        val ketQua = JSONObject()
        ketQua.put("ping_internet_ms", CongCu.lamTron2(tb))
        ketQua.put("mat_goi_internet", thongKe.matGoiPhanTram)
        return ketQua
    }
}
