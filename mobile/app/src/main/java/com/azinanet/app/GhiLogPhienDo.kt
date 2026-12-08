package com.azinanet.app

import android.content.Context
import java.io.File
import java.text.SimpleDateFormat
import java.util.Date
import java.util.Locale

/**
 * Class DUY NHAT cham file log phien do (chuan log nha):
 * 1 phien = 1 file, dong buoc co the [TAG], dong cuoi la phan quyet:
 * "RESULT: SUCCESS — ..." hoac "RESULT: FAIL — ...".
 */
class GhiLogPhienDo(context: Context) {
    private val thuMuc: File = File(context.applicationContext.filesDir, "logs").apply { mkdirs() }
    private var fileHienTai: File? = null

    fun batDau(): File {
        val ten = "phien_" + SimpleDateFormat("yyyyMMdd_HHmmss", Locale.US).format(Date()) + ".log"
        val f = File(thuMuc, ten)
        fileHienTai = f
        ghi("BAT-DAU", "Bắt đầu phiên đo AzinaNet")
        return f
    }

    @Synchronized
    fun ghi(tag: String, noiDung: String) {
        val f = fileHienTai ?: return
        val gio = SimpleDateFormat("HH:mm:ss", Locale.US).format(Date())
        f.appendText("[$tag] $gio $noiDung\n")
    }

    fun ketThuc(thanhCong: Boolean, tomTat: String) {
        val f = fileHienTai ?: return
        val phanQuyet = if (thanhCong) "SUCCESS" else "FAIL"
        f.appendText("RESULT: $phanQuyet — $tomTat\n")
    }

    fun docLog(duongDan: String?): String = try {
        if (duongDan.isNullOrBlank()) "" else File(duongDan).readText()
    } catch (e: Exception) {
        ""
    }
}
