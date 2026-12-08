package com.azinanet.app.util

import java.text.SimpleDateFormat
import java.util.Date
import java.util.Locale
import kotlin.math.sqrt

/** Cong cu dinh dang + thong ke dung chung (1 noi duy nhat cho cac cong thuc nho). */
object CongCu {
    fun lamTron2(x: Double): Double = Math.round(x * 100.0) / 100.0

    fun dinhDangThoiDiem(millis: Long): String =
        SimpleDateFormat("yyyy-MM-dd'T'HH:mm:ssXXX", Locale.US).format(Date(millis))

    fun trungBinh(ds: List<Double>): Double? =
        if (ds.isEmpty()) null else ds.sum() / ds.size

    /** Do lech chuan (population). */
    fun doLechChuan(ds: List<Double>): Double? {
        if (ds.isEmpty()) return null
        val tb = ds.average()
        return sqrt(ds.sumOf { (it - tb) * (it - tb) } / ds.size)
    }
}

/** Thong ke day mau ping: trung binh, jitter (dao dong giua 2 mau lien tiep), mat goi %. */
object ThongKePing {
    data class KetQua(val trungBinh: Double?, val jitter: Double?, val matGoiPhanTram: Double)

    fun tinh(dsMs: List<Double?>, tongSoMau: Int): KetQua {
        val ok = dsMs.filterNotNull()
        val matGoi = if (tongSoMau > 0) (tongSoMau - ok.size) * 100.0 / tongSoMau else 0.0
        val jitter = if (ok.size >= 2) {
            (0 until ok.size - 1).map { kotlin.math.abs(ok[it + 1] - ok[it]) }.average()
        } else null
        return KetQua(CongCu.trungBinh(ok), jitter, CongCu.lamTron2(matGoi))
    }
}

/** Quy doi tan so Wi-Fi (MHz) -> bang tan + so kenh. */
object WifiUtil {
    fun bangTan(tanSoMhz: Int): String = when {
        tanSoMhz >= 4900 -> "5GHz"
        tanSoMhz >= 2400 -> "2.4GHz"
        else -> "Khác"
    }

    fun kenhTuTanSo(tanSoMhz: Int): Int = when {
        tanSoMhz == 2484 -> 14
        tanSoMhz in 2412..2472 -> (tanSoMhz - 2407) / 5
        tanSoMhz in 5000..5900 -> (tanSoMhz - 5000) / 5
        tanSoMhz in 5955..7115 -> (tanSoMhz - 5950) / 5
        else -> 0
    }

    fun ipTuInt(ip: Int): String =
        "${ip and 0xff}.${ip shr 8 and 0xff}.${ip shr 16 and 0xff}.${ip shr 24 and 0xff}"
}
