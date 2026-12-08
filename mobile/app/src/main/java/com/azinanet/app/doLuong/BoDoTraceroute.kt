package com.azinanet.app.doLuong

import com.azinanet.app.util.CongCu
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext
import org.json.JSONArray
import org.json.JSONObject

/**
 * Bo do TRACEROUTE bang ping TTL tang dan (1..15) toi 1.1.1.1:
 * moi TTL chay ping -t <ttl> -c 1, parse dia chi hop tu dong "time to live exceeded"
 * hoac thoi gian khi cham dich. Hop khong tra loi thi ghi dia chi rong.
 * Dung de chan doan: do tre nhay o chang nao (trong nha / nha mang / duong truc).
 */
class BoDoTraceroute : CongDoLuong {
    override fun tenPhan(): String = "traceroute"

    override suspend fun `do`(boiCanh: BoiCanhDo): JSONObject {
        val dich = "1.1.1.1"
        val mang = JSONArray()
        boiCanh.ghiLog("TRACE", "Traceroute tới $dich (tối đa 15 chặng)...")
        for (ttl in 1..15) {
            val (diaChi, ms) = withContext(Dispatchers.IO) {
                try {
                    val pb = ProcessBuilder("/system/bin/ping", "-t", ttl.toString(), "-c", "1", "-W", "2", dich)
                        .redirectErrorStream(true)
                    val p = pb.start()
                    val noiDung = p.inputStream.bufferedReader().readText()
                    p.waitFor()
                    val hopVuot = PhanTichPing.diaChiHopVuotTtl(noiDung)
                    val traLoi = noiDung.lineSequence().mapNotNull { PhanTichPing.phanTichDong(it) }.firstOrNull()
                    when {
                        traLoi != null -> dich to traLoi.second
                        hopVuot != null -> hopVuot to null
                        else -> null to null
                    }
                } catch (e: Exception) {
                    null to null
                }
            }
            val obj = JSONObject()
            obj.put("ttl", ttl)
            if (diaChi != null) obj.put("dia_chi", diaChi) else obj.put("dia_chi", JSONObject.NULL)
            if (ms != null) obj.put("ms", CongCu.lamTron2(ms)) else obj.put("ms", JSONObject.NULL)
            mang.put(obj)
            if (diaChi == dich) break
        }
        boiCanh.ghiLog("TRACE", "Traceroute xong: ${mang.length()} chặng")
        val ketQua = JSONObject()
        ketQua.put("traceroute", mang)
        return ketQua
    }
}
