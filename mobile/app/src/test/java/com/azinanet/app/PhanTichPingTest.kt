package com.azinanet.app

import com.azinanet.app.doLuong.PhanTichPing
import com.azinanet.app.util.ThongKePing
import org.junit.Assert.assertEquals
import org.junit.Assert.assertNull
import org.junit.Test

class PhanTichPingTest {
    @Test
    fun phanTichDongPingChuan() {
        val dong = "64 bytes from 192.168.0.1: icmp_seq=3 ttl=64 time=3.21 ms"
        val (seq, ms) = PhanTichPing.phanTichDong(dong)!!
        assertEquals(3, seq)
        assertEquals(3.21, ms, 0.001)
    }

    @Test
    fun dongKhongPhaiTraLoiThiNull() {
        assertNull(PhanTichPing.phanTichDong("PING 192.168.0.1 (192.168.0.1) 56(84) bytes of data."))
    }

    @Test
    fun ghepMauDanhDauMatGoi() {
        val cacDong = listOf(
            "64 bytes from 192.168.0.1: icmp_seq=1 ttl=64 time=2.0 ms",
            "64 bytes from 192.168.0.1: icmp_seq=2 ttl=64 time=4.0 ms",
            // seq 3 mat
            "64 bytes from 192.168.0.1: icmp_seq=4 ttl=64 time=6.0 ms",
        )
        val mau = PhanTichPing.ghepMau(cacDong, 4)
        assertEquals(4, mau.size)
        assertNull(mau[2].ms)
        val tk = ThongKePing.tinh(mau.map { it.ms }, mau.size)
        assertEquals(4.0, tk.trungBinh!!, 0.001)
        assertEquals(25.0, tk.matGoiPhanTram, 0.001)
    }

    @Test
    fun docDiaChiHopVuotTtl() {
        val noiDung = "From 192.168.0.1 icmp_seq=1 Time to live exceeded"
        assertEquals("192.168.0.1", PhanTichPing.diaChiHopVuotTtl(noiDung))
    }
}
