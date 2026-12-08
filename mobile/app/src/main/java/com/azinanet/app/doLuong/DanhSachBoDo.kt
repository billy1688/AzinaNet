package com.azinanet.app.doLuong

/**
 * DANH SACH DANG KY cac bo do — noi DUY NHAT liet ke bo do nao duoc chay.
 * Them/bot bo do = sua danh sach nay, QuyTrinhDo khong phai sua.
 *
 * Thu tu chay theo chieu TRONG -> NGOAI (Billy chot 08/12/2026):
 *  Chang 1 — Thiet bi dau cuoi: BoDanhGiaThietBi (tuc thi, khong ton mang)
 *  Chang 2 — Modem/Wi-Fi trong nha: BoDoWifi, BoDoPing (gateway), BoQuetLAN, BoDoTocDoLAN
 *  Chang 3 — Duong truyen ngoai: BoDoPingInternet, BoDoTocDo (WAN), BoDoTraceroute
 *  Chang 4 — Dich vu: BoDoDNS (chay cuoi)
 */
object DanhSachBoDo {
    fun tatCa(): List<CongDoLuong> = listOf(
        BoDanhGiaThietBi(),
        BoDoWifi(),
        BoDoPing(),
        BoQuetLAN(),
        BoDoTocDoLAN(),
        BoDoPingInternet(),
        BoDoTocDo(),
        BoDoTraceroute(),
        BoDoDNS(),
    )
}
