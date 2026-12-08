package com.azinanet.app.chandoan

import org.json.JSONObject

/** Ket luan chan doan bang tieng thuong cho nguoi khong ranh ky thuat. */
data class KetLuan(
    val lop: String,
    val tieuDe: String,
    val mucTinCay: Int,
    val hanhDong: List<String>,
)

/**
 * Interface chung cua moi class chan doan (le registry):
 * moi class chi danh gia DUNG 1 lop nguyen nhan, tra null neu khong du dau hieu.
 */
interface ChanDoanPhan {
    fun danhGia(payload: JSONObject): KetLuan?
}

/** Danh sach dang ky cac class chan doan — them/bot o day, quy trinh khong sua. */
object DanhSachChanDoan {
    fun tatCa(): List<ChanDoanPhan> = listOf(
        ChanDoanThietBiDauCuoi(),
        ChanDoanWifiNha(),
        ChanDoanNhaMang(),
        ChanDoanDNS(),
    )
}

/** Quy trinh chan doan tai may: chay moi class, chon ket luan tin cay nhat. */
object QuyTrinhChanDoan {
    fun chay(payload: JSONObject): KetLuan {
        val cacKetLuan = DanhSachChanDoan.tatCa().mapNotNull { it.danhGia(payload) }
        return cacKetLuan.maxByOrNull { it.mucTinCay }
            ?: KetLuan(
                lop = "chua_ro",
                tieuDe = "Mạng có vẻ ổn ở các lớp đã đo",
                mucTinCay = 30,
                hanhDong = listOf(
                    "Nếu vẫn thấy chậm, hãy đo lại vào giờ cao điểm (19h–22h) để so sánh",
                    "Thử đo ở một phòng khác để xem có phải do vị trí không",
                ),
            )
    }
}
