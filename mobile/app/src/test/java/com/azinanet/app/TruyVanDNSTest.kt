package com.azinanet.app

import com.azinanet.app.doLuong.TruyVanDNS
import org.junit.Assert.assertEquals
import org.junit.Assert.assertFalse
import org.junit.Assert.assertTrue
import org.junit.Test

class TruyVanDNSTest {
    @Test
    fun dongGoiDungCauTruc() {
        val (id, goi) = TruyVanDNS.dongGoiGoiHoi("google.com", 0x1234)
        assertEquals(0x1234, id)
        // Header: id + flags RD + QDCOUNT=1
        assertEquals(0x12, goi[0].toInt() and 0xff)
        assertEquals(0x34, goi[1].toInt() and 0xff)
        assertEquals(1, goi[5].toInt() and 0xff)
        // QNAME: 6 google 3 com 0
        assertEquals(6, goi[12].toInt())
        assertEquals('g'.code, goi[13].toInt())
    }

    @Test
    fun tachPhanHoiDung() {
        val id = 0x1234
        val (_, goiHoi) = TruyVanDNS.dongGoiGoiHoi("google.com", id)
        // Che goi dap: copy goi hoi, dat flags 0x8180, ANCOUNT=1, them answer ban ghi A
        val dap = goiHoi.copyOf().toMutableList()
        dap[2] = 0x81.toByte(); dap[3] = 0x80.toByte()
        dap[6] = 0x00; dap[7] = 0x01
        // Answer: name pointer C00C, type A, class IN, TTL 60, RDLEN 4, 1.2.3.4
        val answer = listOf(
            0xC0, 0x0C, 0x00, 0x01, 0x00, 0x01, 0x00, 0x00, 0x00, 0x3C, 0x00, 0x04, 1, 2, 3, 4,
        )
        answer.forEach { dap.add(it.toByte()) }
        assertTrue(TruyVanDNS.tachPhanHoi(dap.toByteArray(), id))
        // Sai id thi khong nhan
        assertFalse(TruyVanDNS.tachPhanHoi(dap.toByteArray(), 0x9999))
    }
}
