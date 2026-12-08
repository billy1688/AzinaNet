package com.azinanet.app

import com.azinanet.app.data.NhaEntity
import com.azinanet.app.data.taoPayloadNha
import org.junit.Assert.assertEquals
import org.junit.Assert.assertFalse
import org.junit.Assert.assertTrue
import org.junit.Test

/**
 * Payload object "nha" phai dung schema may chu:
 * {ma_nha_may, ten_nha, duong, phuong, quan, thanh_pho, nha_mang, goi_cuoc_mbps}
 * — truong null/rong thi bo qua, may chu nhan nullable.
 */
class NhaPayloadTest {

    @Test
    fun hoSoDayDuGuiDuCacKhoa() {
        val nha = NhaEntity(
            id = 7,
            maNhaMay = "uuid-nha-1",
            tenNha = "Nhà tôi",
            duong = "Đường Lê Lợi",
            phuong = "Phường Bến Nghé",
            quan = "Quận 1",
            thanhPho = "TP. Hồ Chí Minh",
            nhaMang = "VNPT",
            goiCuocMbps = 300,
        )
        val payload = taoPayloadNha(nha)
        assertEquals("uuid-nha-1", payload.getString("ma_nha_may"))
        assertEquals("Nhà tôi", payload.getString("ten_nha"))
        assertEquals("Đường Lê Lợi", payload.getString("duong"))
        assertEquals("Phường Bến Nghé", payload.getString("phuong"))
        assertEquals("Quận 1", payload.getString("quan"))
        assertEquals("TP. Hồ Chí Minh", payload.getString("thanh_pho"))
        assertEquals("VNPT", payload.getString("nha_mang"))
        assertEquals(300, payload.getInt("goi_cuoc_mbps"))
    }

    @Test
    fun truongTuyChonNullThiKhongGui() {
        val nha = NhaEntity(
            maNhaMay = "uuid-nha-2",
            tenNha = "Nhà bạn An",
            duong = null,
            phuong = null,
            quan = "Quận 7",
            thanhPho = "TP. Hồ Chí Minh",
            nhaMang = null,
            goiCuocMbps = null,
        )
        val payload = taoPayloadNha(nha)
        assertTrue(payload.has("ma_nha_may"))
        assertTrue(payload.has("ten_nha"))
        assertTrue(payload.has("quan"))
        assertTrue(payload.has("thanh_pho"))
        assertFalse(payload.has("duong"))
        assertFalse(payload.has("phuong"))
        assertFalse(payload.has("nha_mang"))
        assertFalse(payload.has("goi_cuoc_mbps"))
    }

    @Test
    fun chuoiRongCungBiBoQua() {
        val nha = NhaEntity(
            maNhaMay = "uuid-nha-3",
            tenNha = "Nhà trống",
            duong = "  ",
            phuong = "",
            quan = "Huyện Bình Chánh",
            thanhPho = "TP. Hồ Chí Minh",
            nhaMang = " ",
            goiCuocMbps = 100,
        )
        val payload = taoPayloadNha(nha)
        assertFalse(payload.has("duong"))
        assertFalse(payload.has("phuong"))
        assertFalse(payload.has("nha_mang"))
        assertEquals(100, payload.getInt("goi_cuoc_mbps"))
    }

    @Test
    fun diaChiGopVaKhuVucHanhChinhDungKhoaTongHop() {
        val nha = NhaEntity(
            tenNha = "Nhà tôi",
            duong = "12 Nguyễn Huệ",
            phuong = "Phường Bến Nghé",
            quan = "Quận 1",
            thanhPho = "TP. Hồ Chí Minh",
        )
        assertEquals(
            "12 Nguyễn Huệ, Phường Bến Nghé, Quận 1, TP. Hồ Chí Minh",
            nha.diaChiGop(),
        )
        // Khu vuc hanh chinh khong chua so nha/duong — chi phuong, quan, thanh pho
        assertEquals(
            "Phường Bến Nghé, Quận 1, TP. Hồ Chí Minh",
            nha.khuVucHanhChinh(),
        )
    }
}
