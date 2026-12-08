package com.azinanet.app.doLuong

import android.content.Context
import android.net.wifi.WifiManager
import com.azinanet.app.util.WifiUtil
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.async
import kotlinx.coroutines.awaitAll
import kotlinx.coroutines.coroutineScope
import kotlinx.coroutines.sync.Semaphore
import kotlinx.coroutines.sync.withPermit
import kotlinx.coroutines.withContext
import org.json.JSONArray
import org.json.JSONObject
import java.io.File

/** Phan tich bang ARP tu /proc/net/arp (tach rieng de kiem thu duoc). */
object PhanTichArp {
    /** Tra ve danh sach (IP, MAC) cua cac dong ARP day du (flags != 0x0). */
    fun tach(noiDung: String): List<Pair<String, String>> {
        val ketQua = mutableListOf<Pair<String, String>>()
        val cacDong = noiDung.lineSequence().drop(1)
        for (dong in cacDong) {
            val cot = dong.trim().split(Regex("\\s+"))
            if (cot.size < 4) continue
            val ip = cot[0]
            val flags = cot[2]
            val mac = cot[3]
            if (flags == "0x0") continue
            if (!mac.matches(Regex("([0-9a-fA-F]{2}:){5}[0-9a-fA-F]{2}"))) continue
            if (mac.equals("00:00:00:00:00:00", ignoreCase = true)) continue
            ketQua.add(ip to mac.lowercase())
        }
        return ketQua
    }
}

/**
 * Bo QUET LAN: ping song song ca /24 cua Wi-Fi hien tai (toi da 32 luong)
 * de danh thuc bang ARP, roi doc /proc/net/arp lay IP + MAC cua thiet bi dang song.
 */
class BoQuetLAN : CongDoLuong {
    override fun tenPhan(): String = "lan"

    override suspend fun `do`(boiCanh: BoiCanhDo): JSONObject {
        val wifi = boiCanh.context.applicationContext
            .getSystemService(Context.WIFI_SERVICE) as WifiManager
        @Suppress("DEPRECATION")
        val ipInt = wifi.dhcpInfo.ipAddress
        if (ipInt == 0) throw IllegalStateException("Chưa có IP Wi-Fi để quét LAN")
        val ipCuaMay = WifiUtil.ipTuInt(ipInt)
        val tienTo = ipCuaMay.substringBeforeLast('.')
        boiCanh.ghiLog("LAN", "Quét mạng $tienTo.0/24 ...")

        val sema = Semaphore(32)
        coroutineScope {
            (1..254).map { i ->
                async(Dispatchers.IO) {
                    sema.withPermit {
                        try {
                            val p = ProcessBuilder("/system/bin/ping", "-c", "1", "-W", "1", "$tienTo.$i")
                                .redirectErrorStream(true).start()
                            p.inputStream.readBytes()
                            p.waitFor()
                        } catch (e: Exception) {
                            // Bo qua tung host loi
                        }
                    }
                }
            }.awaitAll()
        }

        val noiDungArp = withContext(Dispatchers.IO) { File("/proc/net/arp").readText() }
        val thietBi = PhanTichArp.tach(noiDungArp)
        val mang = JSONArray()
        for ((ip, mac) in thietBi) {
            val obj = JSONObject()
            obj.put("dia_chi_ip", ip)
            obj.put("dia_chi_mac", mac)
            mang.put(obj)
        }
        val ketQua = JSONObject()
        ketQua.put("thiet_bi_lan", mang)
        boiCanh.ghiLog("LAN", "Thấy ${thietBi.size} thiết bị trong LAN")
        return ketQua
    }
}
