package com.azinanet.app

import com.azinanet.app.chandoan.ChanDoanDNS
import com.azinanet.app.chandoan.ChanDoanNhaMang
import com.azinanet.app.chandoan.ChanDoanThietBiDauCuoi
import com.azinanet.app.chandoan.ChanDoanWifiNha
import com.azinanet.app.chandoan.QuyTrinhChanDoan
import org.json.JSONObject
import org.junit.Assert.assertEquals
import org.junit.Assert.assertNull
import org.junit.Test

class ChanDoanTest {

    @Test
    fun thietBiChiHoTro24Ghz() {
        val payload = JSONObject()
            .put("bang_tan", "2.4GHz")
            .put("cuong_do_song_dbm", -50)
            .put(
                "thiet_bi_dau_cuoi",
                JSONObject().put("ho_tro_5ghz", false).put("link_speed_mbps", 72),
            )
        val kl = ChanDoanThietBiDauCuoi().danhGia(payload)
        assertEquals("thiet_bi_dau_cuoi", kl?.lop)
    }

    @Test
    fun thietBiTotThiKhongKetLuan() {
        val payload = JSONObject()
            .put("bang_tan", "5GHz")
            .put("cuong_do_song_dbm", -45)
            .put(
                "thiet_bi_dau_cuoi",
                JSONObject().put("ho_tro_5ghz", true).put("link_speed_mbps", 866)
                    .put("vpn_dang_bat", false).put("tiet_kiem_pin", false),
            )
        assertNull(ChanDoanThietBiDauCuoi().danhGia(payload))
    }

    @Test
    fun songYeuThiLoiWifiNha() {
        val payload = JSONObject().put("cuong_do_song_dbm", -78)
        val kl = ChanDoanWifiNha().danhGia(payload)
        assertEquals("wifi_nha", kl?.lop)
    }

    @Test
    fun wifiNhaTotThiKhongKetLuan() {
        val payload = JSONObject()
            .put("cuong_do_song_dbm", -50)
            .put("ping_tb_ms", 5.0)
            .put("jitter_tb_ms", 2.0)
            .put("ti_le_mat_goi", 0.0)
            .put("kenh", 6)
        assertNull(ChanDoanWifiNha().danhGia(payload))
    }

    @Test
    fun trongNhaTotNgoaiXauThiLoiNhaMang() {
        val payload = JSONObject()
            .put("ping_tb_ms", 5.0)
            .put("ti_le_mat_goi", 0.0)
            .put("ping_internet_ms", 130.0)
            .put("toc_do_tai_xuong_mbps", 6.0)
        val kl = ChanDoanNhaMang().danhGia(payload)
        assertEquals("nha_mang", kl?.lop)
    }

    @Test
    fun pingGatewayXauThiKhongDoLoiNhaMang() {
        val payload = JSONObject()
            .put("ping_tb_ms", 95.0)
            .put("ti_le_mat_goi", 0.0)
            .put("ping_internet_ms", 130.0)
        assertNull(ChanDoanNhaMang().danhGia(payload))
    }

    @Test
    fun dnsChamThiLoiDNS() {
        val payload = JSONObject()
            .put("dns_ms", 260.0)
            .put("dns_ung_vien_ms", 18.0)
        val kl = ChanDoanDNS().danhGia(payload)
        assertEquals("dns_dich_vu", kl?.lop)
    }

    @Test
    fun dnsNhanhThiKhongKetLuan() {
        val payload = JSONObject().put("dns_ms", 25.0)
        assertNull(ChanDoanDNS().danhGia(payload))
    }

    @Test
    fun tocDoDuoi50PhanTramGoiCuocThiLoiNhaMang() {
        val payload = JSONObject()
            .put("ping_tb_ms", 5.0)
            .put("ti_le_mat_goi", 0.0)
            .put("goi_cuoc_mbps", 200)
            .put("toc_do_tai_xuong_mbps", 60.0)
        val kl = ChanDoanNhaMang().danhGia(payload)
        assertEquals("nha_mang", kl?.lop)
    }

    @Test
    fun tocDoDatGoiCuocThiKhongKetLuanNhaMang() {
        val payload = JSONObject()
            .put("ping_tb_ms", 5.0)
            .put("ti_le_mat_goi", 0.0)
            .put("goi_cuoc_mbps", 200)
            .put("toc_do_tai_xuong_mbps", 150.0)
        assertNull(ChanDoanNhaMang().danhGia(payload))
    }

    @Test
    fun khongCoGoiCuocThiDungLuatPingInternetCu() {
        val payload = JSONObject()
            .put("ping_tb_ms", 5.0)
            .put("ti_le_mat_goi", 0.0)
            .put("toc_do_tai_xuong_mbps", 60.0)
        // Khong goi cuoc, khong ping internet, toc do 60 khong du dau hieu
        assertNull(ChanDoanNhaMang().danhGia(payload))
    }

    @Test
    fun khongDuDauHieuThiChuaRo() {
        val kl = QuyTrinhChanDoan.chay(JSONObject())
        assertEquals("chua_ro", kl.lop)
    }
}
