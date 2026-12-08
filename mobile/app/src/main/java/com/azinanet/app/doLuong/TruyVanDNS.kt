package com.azinanet.app.doLuong

import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext
import java.net.DatagramPacket
import java.net.DatagramSocket
import java.net.InetAddress
import kotlin.random.Random

/**
 * Truy van DNS qua UDP tu dong goi (khong qua resolver he thong)
 * de do rieng tung DNS server (1.1.1.1, 8.8.8.8...).
 */
object TruyVanDNS {

    /** Dong goi goi hoi DNS type A cho 1 ten mien. Tra ve (id, goi). */
    fun dongGoiGoiHoi(tenMien: String, id: Int = Random.nextInt(0, 65536)): Pair<Int, ByteArray> {
        val out = mutableListOf<Byte>()
        out.add((id shr 8).toByte()); out.add(id.toByte())
        out.add(0x01); out.add(0x00) // flags: recursion desired
        out.add(0x00); out.add(0x01) // QDCOUNT = 1
        out.add(0x00); out.add(0x00) // ANCOUNT
        out.add(0x00); out.add(0x00) // NSCOUNT
        out.add(0x00); out.add(0x00) // ARCOUNT
        for (nhan in tenMien.trim('.').split('.')) {
            out.add(nhan.length.toByte())
            for (c in nhan) out.add(c.code.toByte())
        }
        out.add(0x00)
        out.add(0x00); out.add(0x01) // QTYPE A
        out.add(0x00); out.add(0x01) // QCLASS IN
        return id to out.toByteArray()
    }

    /** Kiem tra goi dap: dung id, QR=1, RCODE=0, co it nhat 1 ban ghi tra loi. */
    fun tachPhanHoi(goi: ByteArray, idMongDoi: Int): Boolean {
        if (goi.size < 12) return false
        val id = ((goi[0].toInt() and 0xff) shl 8) or (goi[1].toInt() and 0xff)
        if (id != idMongDoi) return false
        val flags = goi[2].toInt() and 0xff
        if (flags and 0x80 == 0) return false // QR phai = 1
        val rcode = goi[3].toInt() and 0x0f
        if (rcode != 0) return false
        val anCount = ((goi[6].toInt() and 0xff) shl 8) or (goi[7].toInt() and 0xff)
        return anCount > 0
    }

    /** Do thoi gian phan giai 1 ten mien qua 1 DNS server, tra ms hoac null neu loi/timeout. */
    suspend fun doThoiGian(server: String, tenMien: String, timeoutMs: Int = 2000): Double? =
        withContext(Dispatchers.IO) {
            try {
                val (id, goi) = dongGoiGoiHoi(tenMien)
                DatagramSocket().use { socket ->
                    socket.soTimeout = timeoutMs
                    val diaChi = InetAddress.getByName(server)
                    socket.send(DatagramPacket(goi, goi.size, diaChi, 53))
                    val dem = ByteArray(1024)
                    val nhan = DatagramPacket(dem, dem.size)
                    val batDau = System.nanoTime()
                    socket.receive(nhan)
                    val ms = (System.nanoTime() - batDau) / 1e6
                    if (tachPhanHoi(dem.copyOf(nhan.length), id)) ms else null
                }
            } catch (e: Exception) {
                null
            }
        }
}
