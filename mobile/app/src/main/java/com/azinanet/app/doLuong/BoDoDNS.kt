package com.azinanet.app.doLuong

import com.azinanet.app.util.CongCu
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext
import org.json.JSONObject
import java.net.InetAddress

/**
 * Bo do DNS: thoi gian phan giai qua resolver he thong (dns_ms)
 * + qua 1.1.1.1 (dns_ung_vien_ms) va 8.8.8.8 bang truy van UDP tu dong goi.
 */
class BoDoDNS : CongDoLuong {
    override fun tenPhan(): String = "dns"

    private val cacMien = listOf("google.com", "facebook.com", "vnexpress.net")

    override suspend fun `do`(boiCanh: BoiCanhDo): JSONObject {
        // Resolver he thong
        val lanHeThong = mutableListOf<Double>()
        for (mien in cacMien) {
            val ms = withContext(Dispatchers.IO) {
                try {
                    val batDau = System.nanoTime()
                    InetAddress.getAllByName(mien)
                    (System.nanoTime() - batDau) / 1e6
                } catch (e: Exception) {
                    null
                }
            }
            if (ms != null) lanHeThong.add(ms)
        }
        val dnsHeThong = CongCu.trungBinh(lanHeThong)

        suspend fun doQua(server: String): Double? {
            val lan = cacMien.mapNotNull { TruyVanDNS.doThoiGian(server, it) }
            return CongCu.trungBinh(lan)
        }
        val dns1111 = doQua("1.1.1.1")
        val dns8888 = doQua("8.8.8.8")

        val ketQua = JSONObject()
        dnsHeThong?.let { ketQua.put("dns_ms", CongCu.lamTron2(it)) }
        dns1111?.let { ketQua.put("dns_ung_vien_ms", CongCu.lamTron2(it)) }
        dns8888?.let { ketQua.put("dns_8888_ms", CongCu.lamTron2(it)) }
        boiCanh.ghiLog(
            "DNS",
            "Hệ thống ${dnsHeThong?.let { CongCu.lamTron2(it) } ?: "-"}ms, " +
                "1.1.1.1 ${dns1111?.let { CongCu.lamTron2(it) } ?: "-"}ms, " +
                "8.8.8.8 ${dns8888?.let { CongCu.lamTron2(it) } ?: "-"}ms",
        )
        if (dnsHeThong == null && dns1111 == null) throw IllegalStateException("Không phân giải được tên miền nào")
        return ketQua
    }
}
