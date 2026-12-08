package com.azinanet.app

import android.content.Context
import com.azinanet.app.chandoan.QuyTrinhChanDoan
import com.azinanet.app.data.KhoLuotDo
import com.azinanet.app.data.LuotDoEntity
import com.azinanet.app.data.NhaEntity
import com.azinanet.app.data.taoPayloadNha
import com.azinanet.app.doLuong.BoiCanhDo
import com.azinanet.app.doLuong.DanhSachBoDo
import com.azinanet.app.dongbo.DongBoMayChu
import com.azinanet.app.util.CongCu
import com.azinanet.app.util.DiemOnDinh
import com.azinanet.app.util.ThongKePing
import org.json.JSONArray
import org.json.JSONObject

/**
 * Quy trinh 1 phien do tren dien thoai (dong goi tron 1 luot):
 * chay cac bo do theo DanhSachBoDo (cach ly loi tung phan) -> gom payload
 * -> chan doan tai may -> cham diem on dinh tai may -> LUU DB TREN MAY (offline-first).
 * Dong bo ve may chu la buoc rieng cua DongBoWorker, tach han khoi viec do.
 * Trang thai tung phan bao ra UI qua onTienDo(tenPhan, trangThai).
 */
class QuyTrinhDo(
    context: Context,
    private val khoLuotDo: KhoLuotDo,
    private val ghiLog: GhiLogPhienDo,
) {
    private val appContext = context.applicationContext

    suspend fun chay(
        nha: NhaEntity,
        tenKhu: String,
        chiaSeAnDanh: Boolean,
        serverUrl: String,
        apiKey: String,
        onTienDo: (String, String) -> Unit,
    ): LuotDoEntity {
        // Ho so nha la nguon chuan: ten nha, nha mang, goi cuoc, khu vuc
        // deu lay tu ho so — nguoi do chi chon nha + nhap khu vuc trong nha.
        val tenNha = nha.tenNha
        val goiCuocMbps = nha.goiCuocMbps
        val khuVucHanhChinh = nha.khuVucHanhChinh()
        val fileLog = ghiLog.batDau()
        ghiLog.ghi("PHIEN", "Nhà: $tenNha · Khu: $tenKhu" + if (khuVucHanhChinh.isNotBlank()) " · Khu vực: $khuVucHanhChinh" else "")
        val batDau = System.currentTimeMillis()
        val boiCanh = BoiCanhDo(
            context = appContext,
            thoiLuongGiay = 30,
            serverUrl = serverUrl,
            apiKey = apiKey,
            ghiLog = { tag, noiDung -> ghiLog.ghi(tag, noiDung) },
        )

        val payload = JSONObject()
        var soPhanLoi = 0
        var soPhanChay = 0
        for (boDo in DanhSachBoDo.tatCa()) {
            val ten = boDo.tenPhan()
            onTienDo(ten, "dang_chay")
            try {
                val phan = boDo.`do`(boiCanh)
                soPhanChay++
                if (phan.optBoolean("bo_qua", false)) {
                    onTienDo(ten, "bo_qua")
                } else {
                    onTienDo(ten, "xong")
                }
                gopPhan(payload, phan)
            } catch (e: Exception) {
                soPhanLoi++
                onTienDo(ten, "loi")
                ghiLog.ghi("LOI", "Phần $ten lỗi: ${e.message}")
            }
        }

        // Truong dinh danh cua luot + UUID phia may de may chu chong gui trung
        val maLuotDoMay = java.util.UUID.randomUUID().toString()
        payload.put("ma_luot_do_may", maLuotDoMay)
        // Object nha day du de may chu updateOrCreate ho so + gan nha_id;
        // cap luot van giu nha_mang/goi_cuoc lay tu ho so (tuong thich 2 duong)
        payload.put("nha", taoPayloadNha(nha))
        nha.nhaMang?.takeIf { it.isNotBlank() }?.let { payload.put("nha_mang", it) }
        payload.put("ten_khu", "$tenNha - $tenKhu")
        payload.put("ten_nha", tenNha)
        payload.put("ten_khu_vuc", tenKhu)
        val thietBi = payload.optJSONObject("thiet_bi_dau_cuoi")
        payload.put("ten_thiet_bi", thietBi?.optString("model") ?: android.os.Build.MODEL)
        if (goiCuocMbps != null) payload.put("goi_cuoc_mbps", goiCuocMbps)
        payload.put("bat_dau_luc", CongCu.dinhDangThoiDiem(batDau))
        payload.put("ket_thuc_luc", CongCu.dinhDangThoiDiem(System.currentTimeMillis()))
        payload.put("dong_y_chia_se", chiaSeAnDanh)

        // Nha mang + khu vuc: chi dua vao payload khi nguoi dung dong y chia se an danh
        var nhaMang: String? = null
        if (chiaSeAnDanh) {
            val (org, ip) = DongBoMayChu.phatHienNhaMang()
            nhaMang = org
            if (org != null) payload.put("nha_mang", org)
            if (ip != null) payload.put("ip_cong_cong", ip)
            if (khuVucHanhChinh.isNotBlank()) payload.put("khu_vuc_hanh_chinh", khuVucHanhChinh)
            ghiLog.ghi("CHIA-SE", "Đồng ý chia sẻ ẩn danh: nhà mạng ${org ?: "không rõ"}, khu vực ${khuVucHanhChinh.ifBlank { "không ghi" }}")
        }

        // Diem on dinh tai may tu day mau ping + song
        val dsPing = mutableListOf<Double?>()
        val mangMau = payload.optJSONArray("mau_do")
        if (mangMau != null) {
            for (i in 0 until mangMau.length()) {
                val m = mangMau.optJSONObject(i) ?: continue
                dsPing.add(if (m.isNull("ping_ms")) null else m.optDouble("ping_ms"))
            }
        }
        val daoDong = CongCu.doLechChuan(dsPing.filterNotNull())
        val diem = DiemOnDinh.tinh(
            pingTbMs = if (payload.has("ping_tb_ms")) payload.optDouble("ping_tb_ms") else null,
            doDaoDongMs = daoDong,
            jitterMs = if (payload.has("jitter_tb_ms")) payload.optDouble("jitter_tb_ms") else null,
            matGoiPhanTram = if (payload.has("ti_le_mat_goi")) payload.optDouble("ti_le_mat_goi") else null,
            songDbm = if (payload.has("cuong_do_song_dbm")) payload.optDouble("cuong_do_song_dbm") else null,
        )
        if (diem != null) payload.put("diem_on_dinh_tai_may", diem)

        // Chan doan tai may
        val ketLuan = QuyTrinhChanDoan.chay(payload)
        ghiLog.ghi("CHAN-DOAN", "${ketLuan.tieuDe} (tin cậy ${ketLuan.mucTinCay}, lớp ${ketLuan.lop})")

        val thanhCong = soPhanChay > 0
        ghiLog.ketThuc(
            thanhCong,
            "chạy $soPhanChay phần, lỗi $soPhanLoi phần, điểm ${diem ?: "-"}, kết luận: ${ketLuan.tieuDe}",
        )

        val entity = LuotDoEntity(
            maLuotDoMay = maLuotDoMay,
            thoiGian = batDau,
            tenNha = tenNha,
            tenKhu = tenKhu,
            nhaId = nha.id,
            khuVucHanhChinh = khuVucHanhChinh.ifBlank { null },
            payloadJson = payload.toString(),
            ketLuanLop = ketLuan.lop,
            ketLuanTieuDe = ketLuan.tieuDe,
            ketLuanHanhDong = ketLuan.hanhDong.joinToString("\n"),
            diemOnDinh = diem,
            trangThaiDongBo = LuotDoEntity.TRANG_THAI_CHUA_GUI,
            logFile = fileLog.absolutePath,
        )
        // OFFLINE-FIRST: do xong la LUU TREN MAY truoc, khong phu thuoc mang.
        // Viec gui la buoc rieng do DongBoWorker (WorkManager) dam nhiem:
        // tu chay khi co mang VA toi duoc may chu, nguoi dung khong phai bam.
        val id = khoLuotDo.them(entity)
        val daLuu = entity.copy(id = id)
        ghiLog.ghi("DONG-BO", "Đã lưu trên máy — sẽ tự gửi về máy chủ khi tới được")
        com.azinanet.app.dongbo.DongBoScheduler.lichGui(appContext)
        return daLuu
    }

    /** Gop 1 phan ket qua vao payload chung (khoa nao trung thi phan sau ghi de). */
    private fun gopPhan(payload: JSONObject, phan: JSONObject) {
        val khoa = phan.keys()
        while (khoa.hasNext()) {
            val k = khoa.next()
            if (k == "bo_qua" || k == "ly_do") continue
            payload.put(k, phan.get(k))
        }
    }
}
