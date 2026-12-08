package com.azinanet.app.chandoan

import com.azinanet.app.util.CongCu
import org.json.JSONObject

/** Lop 4: nguyen nhan o DNS / dich vu (mang nhanh nhung phan giai ten mien cham). */
class ChanDoanDNS : ChanDoanPhan {
    override fun danhGia(payload: JSONObject): KetLuan? {
        val dns = if (payload.has("dns_ms")) payload.optDouble("dns_ms") else Double.NaN
        val dnsUngVien = if (payload.has("dns_ung_vien_ms")) payload.optDouble("dns_ung_vien_ms") else Double.NaN
        if (dns.isNaN() || dns <= 100) return null
        val goiYDNS = if (!dnsUngVien.isNaN() && dnsUngVien < dns * 0.6) {
            "Đổi DNS của router/Wi-Fi sang 1.1.1.1 (đo được ${CongCu.lamTron2(dnsUngVien)}ms, nhanh hơn hẳn DNS hiện tại ${CongCu.lamTron2(dns)}ms)"
        } else {
            "Thử đổi DNS sang 1.1.1.1 hoặc 8.8.8.8 trong trang quản trị router"
        }
        return KetLuan(
            lop = "dns_dich_vu",
            tieuDe = "Mở web chậm do DNS phân giải tên miền quá chậm",
            mucTinCay = 75,
            hanhDong = listOf(
                goiYDNS,
                "Hiện tượng điển hình: bấm vào trang web phải chờ lâu mới bắt đầu tải, nhưng tải rồi thì nhanh",
            ),
        )
    }
}
