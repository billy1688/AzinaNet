package com.azinanet.app.chandoan

import org.json.JSONObject

/** Lop 1: nguyen nhan o chinh THIET BI dang do (phan cung Wi-Fi yeu / VPN / tiet kiem pin). */
class ChanDoanThietBiDauCuoi : ChanDoanPhan {
    override fun danhGia(payload: JSONObject): KetLuan? {
        val tb = payload.optJSONObject("thiet_bi_dau_cuoi") ?: return null
        val song = if (payload.has("cuong_do_song_dbm")) payload.optDouble("cuong_do_song_dbm") else Double.NaN
        val link = tb.optInt("link_speed_mbps", -1)
        val hoTro5 = tb.optBoolean("ho_tro_5ghz", true)
        val bangTan = payload.optString("bang_tan", "")

        // May khong co 5GHz va dang bat bang 2.4GHz cham
        if (!hoTro5 && bangTan.startsWith("2.4")) {
            return KetLuan(
                lop = "thiet_bi_dau_cuoi",
                tieuDe = "Chậm do điện thoại chỉ hỗ trợ Wi-Fi 2.4GHz",
                mucTinCay = 80,
                hanhDong = listOf(
                    "Thiết bị này không bắt được băng 5GHz nhanh hơn — đây là giới hạn của máy",
                    "Khi cần tốc độ cao (họp video, tải file), hãy dùng thiết bị khác có 5GHz",
                ),
            )
        }
        // Song manh nhung toc do lien ket thap -> gioi han phan cung Wi-Fi cua may
        if (!song.isNaN() && song >= -55 && link in 1..99) {
            return KetLuan(
                lop = "thiet_bi_dau_cuoi",
                tieuDe = "Chậm do khả năng Wi-Fi của thiết bị này có hạn",
                mucTinCay = 85,
                hanhDong = listOf(
                    "Sóng rất mạnh nhưng tốc độ kết nối của máy chỉ $link Mbps — máy là điểm nghẽn",
                    "Thử đo bằng một điện thoại đời mới hơn tại đúng vị trí này để đối chiếu",
                ),
            )
        }
        // Dang bat VPN: so do bi anh huong
        if (tb.optBoolean("vpn_dang_bat", false)) {
            return KetLuan(
                lop = "thiet_bi_dau_cuoi",
                tieuDe = "Số đo đang bị ảnh hưởng vì điện thoại đang bật VPN",
                mucTinCay = 60,
                hanhDong = listOf(
                    "Tắt VPN rồi đo lại để có kết quả đúng với mạng nhà",
                ),
            )
        }
        // Tiet kiem pin co the lam Wi-Fi yeu di
        if (tb.optBoolean("tiet_kiem_pin", false) && !song.isNaN() && song < -65) {
            return KetLuan(
                lop = "thiet_bi_dau_cuoi",
                tieuDe = "Điện thoại đang ở chế độ tiết kiệm pin, Wi-Fi có thể bị hạn chế",
                mucTinCay = 45,
                hanhDong = listOf(
                    "Tắt tiết kiệm pin rồi đo lại tại vị trí này",
                ),
            )
        }
        return null
    }
}
