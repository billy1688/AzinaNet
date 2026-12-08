package com.azinanet.app.util

/**
 * Cham diem on dinh TAI MAY (ban rut gon cua cong thuc may chu):
 * thang 100, tru dan theo ping TB, do dao dong ping (lech chuan), jitter,
 * ti le mat goi va cuong do song. Chi ap dung tieu chi nao co du lieu.
 */
object DiemOnDinh {
    fun tinh(
        pingTbMs: Double?,
        doDaoDongMs: Double?,
        jitterMs: Double?,
        matGoiPhanTram: Double?,
        songDbm: Double?,
    ): Double? {
        var coDuLieu = false
        var diem = 100.0
        if (pingTbMs != null) {
            coDuLieu = true
            diem -= when {
                pingTbMs <= 20 -> 0.0
                pingTbMs <= 50 -> 5.0
                pingTbMs <= 100 -> 12.0
                else -> 20.0
            }
        }
        if (doDaoDongMs != null) {
            coDuLieu = true
            diem -= when {
                doDaoDongMs <= 5 -> 0.0
                doDaoDongMs <= 15 -> 5.0
                doDaoDongMs <= 30 -> 10.0
                else -> 15.0
            }
        }
        if (jitterMs != null) {
            coDuLieu = true
            diem -= when {
                jitterMs <= 5 -> 0.0
                jitterMs <= 15 -> 5.0
                jitterMs <= 30 -> 10.0
                else -> 15.0
            }
        }
        if (matGoiPhanTram != null) {
            coDuLieu = true
            diem -= when {
                matGoiPhanTram <= 0.0 -> 0.0
                matGoiPhanTram <= 2 -> 5.0
                matGoiPhanTram <= 5 -> 12.0
                else -> 20.0
            }
        }
        if (songDbm != null) {
            coDuLieu = true
            diem -= when {
                songDbm >= -55 -> 0.0
                songDbm >= -65 -> 4.0
                songDbm >= -70 -> 8.0
                songDbm >= -80 -> 14.0
                else -> 20.0
            }
        }
        if (!coDuLieu) return null
        return CongCu.lamTron2(diem.coerceIn(0.0, 100.0))
    }
}
