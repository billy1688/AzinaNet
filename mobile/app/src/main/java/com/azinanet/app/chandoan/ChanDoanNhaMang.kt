package com.azinanet.app.chandoan

import org.json.JSONObject

/** Lop 3: nguyen nhan o DUONG TRUYEN NHA MANG (trong nha tot nhung ra Internet xau). */
class ChanDoanNhaMang : ChanDoanPhan {
    override fun danhGia(payload: JSONObject): KetLuan? {
        val pingGw = if (payload.has("ping_tb_ms")) payload.optDouble("ping_tb_ms") else Double.NaN
        val matGoi = if (payload.has("ti_le_mat_goi")) payload.optDouble("ti_le_mat_goi") else Double.NaN
        val pingNet = if (payload.has("ping_internet_ms")) payload.optDouble("ping_internet_ms") else Double.NaN
        val xuong = if (payload.has("toc_do_tai_xuong_mbps")) payload.optDouble("toc_do_tai_xuong_mbps") else Double.NaN
        val lanXuong = if (payload.has("toc_do_lan_xuong_mbps")) payload.optDouble("toc_do_lan_xuong_mbps") else Double.NaN

        val trongNhaTot = !pingGw.isNaN() && pingGw <= 20 && (matGoi.isNaN() || matGoi <= 1)
        if (!trongNhaTot) return null

        // Doi chieu goi cuoc: toc do thuc do duoi 50% goi cuoc trong khi trong nha tot
        val goiCuoc = if (payload.has("goi_cuoc_mbps")) payload.optDouble("goi_cuoc_mbps") else Double.NaN
        if (!goiCuoc.isNaN() && goiCuoc > 0 && !xuong.isNaN() && xuong < goiCuoc * 0.5) {
            return KetLuan(
                lop = "nha_mang",
                tieuDe = "Chậm do đường truyền nhà mạng không đạt gói cước",
                mucTinCay = 82,
                hanhDong = listOf(
                    "Tốc độ thực đo chỉ ${xuong.toInt()} Mbps, chưa tới một nửa gói cước ${goiCuoc.toInt()} Mbps bạn đang dùng, trong khi mạng trong nhà vẫn tốt",
                    "Gọi nhà mạng báo sự cố và đọc cho họ hai con số này",
                    "Xem mục gợi ý nhà mạng theo khu vực (khi đủ dữ liệu) để có hướng thay thế",
                ),
            )
        }

        // Noi bo nhanh ma Internet cham -> nha mang
        if (!lanXuong.isNaN() && !xuong.isNaN() && lanXuong > 50 && xuong < lanXuong * 0.4) {
            return KetLuan(
                lop = "nha_mang",
                tieuDe = "Chậm do đường truyền nhà mạng, không phải Wi-Fi nhà bạn",
                mucTinCay = 85,
                hanhDong = listOf(
                    "Mạng nội bộ trong nhà vẫn nhanh — lỗi nằm ngoài nhà",
                    "Gọi nhà mạng báo sự cố và đọc cho họ kết quả đo này (tốc độ thực đo thấp hơn nhiều so với trong nhà)",
                    "Xem mục gợi ý nhà mạng theo khu vực (khi đủ dữ liệu) để có hướng thay thế",
                ),
            )
        }
        if ((!pingNet.isNaN() && pingNet > 80) || (!xuong.isNaN() && xuong < 10)) {
            // Kiem tra traceroute: do tre nhay o chang 2-3 (mang truy cap cua nha mang)
            var tinCay = 80
            val trace = payload.optJSONArray("traceroute")
            if (trace != null) {
                var msTruoc = 0.0
                for (i in 0 until minOf(trace.length(), 3)) {
                    val hop = trace.optJSONObject(i) ?: continue
                    val ms = hop.optDouble("ms", Double.NaN)
                    if (!ms.isNaN()) {
                        if (i >= 1 && ms - msTruoc > 60) tinCay = 88
                        msTruoc = ms
                    }
                }
            }
            return KetLuan(
                lop = "nha_mang",
                tieuDe = "Chậm do đường truyền nhà mạng ở khu vực này",
                mucTinCay = tinCay,
                hanhDong = listOf(
                    "Trong nhà đo vẫn tốt nhưng ra Internet bị chậm/trễ cao — đây là phía nhà mạng",
                    "Đo lại vào khung giờ khác: chỉ chậm giờ cao điểm (19h–22h) là dấu hiệu nghẽn khu vực của nhà mạng",
                    "Lưu lại các lượt đo này làm bằng chứng khi làm việc với nhà mạng",
                ),
            )
        }
        return null
    }
}
