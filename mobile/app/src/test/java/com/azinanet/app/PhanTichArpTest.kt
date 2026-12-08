package com.azinanet.app

import com.azinanet.app.doLuong.PhanTichArp
import org.junit.Assert.assertEquals
import org.junit.Test

class PhanTichArpTest {
    @Test
    fun tachBangArpChuan() {
        val noiDung = """
            IP address       HW type     Flags       HW address            Mask     Device
            192.168.0.1      0x1         0x2         aa:bb:cc:dd:ee:ff     *        wlan0
            192.168.0.50     0x1         0x0         00:00:00:00:00:00     *        wlan0
            192.168.0.51     0x1         0x2         11:22:33:44:55:66     *        wlan0
        """.trimIndent()
        val ds = PhanTichArp.tach(noiDung)
        // Dong flags 0x0 (chua phan giai xong) bi loai
        assertEquals(2, ds.size)
        assertEquals("192.168.0.1" to "aa:bb:cc:dd:ee:ff", ds[0])
        assertEquals("192.168.0.51" to "11:22:33:44:55:66", ds[1])
    }
}
