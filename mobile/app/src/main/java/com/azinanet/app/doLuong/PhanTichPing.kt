package com.azinanet.app.doLuong

import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext
import java.util.concurrent.TimeUnit

/** 1 mau ping: ms = null nghia la mat goi. */
data class MauPing(val seq: Int, val ms: Double?)

/**
 * Chay /system/bin/ping cua Android va phan tich ket qua.
 * Class nay la noi DUY NHAT trong app chay lenh ping.
 */
object PhanTichPing {
    private val reThoiGian = Regex("""time[=<]([\d.]+)\s*ms""")
    private val reSeq = Regex("""icmp_seq=(\d+)""")
    private val reFrom = Regex("""^From\s+(\S+)\s+icmp_seq=(\d+)""", RegexOption.MULTILINE)

    /** Phan tich 1 dong ping thanh (seq, ms) — null neu dong khong phai dong tra loi. */
    fun phanTichDong(dong: String): Pair<Int, Double>? {
        val seq = reSeq.find(dong)?.groupValues?.get(1)?.toIntOrNull() ?: return null
        val ms = reThoiGian.find(dong)?.groupValues?.get(1)?.toDoubleOrNull() ?: return null
        return seq to ms
    }

    /** Ghep cac dong thanh day mau theo seq 1..tongSo; seq thieu = mat goi. */
    fun ghepMau(cacDong: List<String>, tongSo: Int): List<MauPing> {
        val theoSeq = mutableMapOf<Int, Double>()
        for (dong in cacDong) {
            phanTichDong(dong)?.let { theoSeq[it.first] = it.second }
        }
        return (1..tongSo).map { seq -> MauPing(seq, theoSeq[seq]) }
    }

    /** Dia chi hop tra loi "time to live exceeded" (cho traceroute). */
    fun diaChiHopVuotTtl(noiDung: String): String? =
        reFrom.find(noiDung)?.groupValues?.get(1)

    /** Chay ping, tra ve toan bo dong stdout. Loi tien trinh -> nem exception. */
    suspend fun chayPing(
        host: String,
        soGoi: Int,
        khoangGiay: Int = 0,
        ttl: Int? = null,
        choMoiGoiGiay: Int = 2,
    ): List<String> = withContext(Dispatchers.IO) {
        val lenh = mutableListOf("/system/bin/ping", "-c", soGoi.toString(), "-W", choMoiGoiGiay.toString())
        if (khoangGiay > 0) {
            lenh.add("-i")
            lenh.add(khoangGiay.toString())
        }
        if (ttl != null) {
            lenh.add("-t")
            lenh.add(ttl.toString())
        }
        lenh.add(host)
        val pb = ProcessBuilder(lenh).redirectErrorStream(true)
        val tienTrinh = pb.start()
        val dong = mutableListOf<String>()
        tienTrinh.inputStream.bufferedReader().forEachLine { dong.add(it) }
        // Tong thoi gian toi da: soGoi * (khoang + cho) + du phong 5s
        val gioiHan = soGoi.toLong() * (khoangGiay + choMoiGoiGiay) + 5
        if (!tienTrinh.waitFor(gioiHan, TimeUnit.SECONDS)) {
            tienTrinh.destroyForcibly()
            throw IllegalStateException("Ping $host qua thoi gian cho phep")
        }
        dong
    }
}
