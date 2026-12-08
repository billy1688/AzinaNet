package com.azinanet.app.chandoan

import org.json.JSONObject

/** Lop 2: nguyen nhan o WI-FI / ROUTER trong nha (song yeu, kenh nghen, ping gateway xau). */
class ChanDoanWifiNha : ChanDoanPhan {
    override fun danhGia(payload: JSONObject): KetLuan? {
        val song = if (payload.has("cuong_do_song_dbm")) payload.optDouble("cuong_do_song_dbm") else Double.NaN
        val pingGw = if (payload.has("ping_tb_ms")) payload.optDouble("ping_tb_ms") else Double.NaN
        val jitter = if (payload.has("jitter_tb_ms")) payload.optDouble("jitter_tb_ms") else Double.NaN
        val matGoi = if (payload.has("ti_le_mat_goi")) payload.optDouble("ti_le_mat_goi") else Double.NaN

        if (!song.isNaN() && song < -70) {
            return KetLuan(
                lop = "wifi_nha",
                tieuDe = "Chậm do sóng Wi-Fi ở vị trí này yếu",
                mucTinCay = 85,
                hanhDong = listOf(
                    "Đưa thiết bị lại gần router hơn hoặc dời router ra chỗ thoáng, cao và gần giữa nhà",
                    "Nếu phòng này luôn yếu sóng, cân nhắc thêm một điểm phát (repeater/mesh) ở giữa đường",
                    "Ưu tiên băng 5GHz khi ở gần router, 2.4GHz khi ở xa/xuyên tường",
                ),
            )
        }
        if ((!pingGw.isNaN() && pingGw > 50) || (!jitter.isNaN() && jitter > 30) || (!matGoi.isNaN() && matGoi > 2)) {
            return KetLuan(
                lop = "wifi_nha",
                tieuDe = "Chậm do Wi-Fi trong nhà không ổn định",
                mucTinCay = 75,
                hanhDong = listOf(
                    "Khởi động lại router (tắt nguồn 30 giây rồi bật lại)",
                    "Kiểm tra kênh Wi-Fi: nhiều nhà hàng xóm dùng chung kênh sẽ gây nhiễu — xem phần chi tiết để biết kênh ít nghẽn",
                    "Đo lại ở vị trí sát router: nếu sát router mà vẫn chập chờn thì lỗi ở router",
                ),
            )
        }
        // Kenh nghen: >=2 mang hang xom cung kenh va song manh
        val kenh = payload.optInt("kenh", -1)
        val hangXom = payload.optJSONArray("mang_hang_xom")
        if (kenh > 0 && hangXom != null) {
            var dem = 0
            for (i in 0 until hangXom.length()) {
                val ap = hangXom.optJSONObject(i) ?: continue
                if (ap.optInt("kenh", -1) == kenh && ap.optDouble("cuong_do_song_dbm", -100.0) > -70) dem++
            }
            if (dem >= 2) {
                return KetLuan(
                    lop = "wifi_nha",
                    tieuDe = "Chậm do kênh Wi-Fi đang bị nhiều nhà hàng xóm dùng chung",
                    mucTinCay = 65,
                    hanhDong = listOf(
                        "Vào trang quản trị router và đổi sang kênh ít người dùng (xem chi tiết để biết kênh gợi ý)",
                        "Với băng 2.4GHz, ưu tiên các kênh 1, 6 hoặc 11",
                    ),
                )
            }
        }
        return null
    }
}
