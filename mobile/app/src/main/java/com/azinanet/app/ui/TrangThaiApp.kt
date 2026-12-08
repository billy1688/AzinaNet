package com.azinanet.app.ui

import android.app.Application
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.setValue
import androidx.lifecycle.AndroidViewModel
import androidx.lifecycle.viewModelScope
import androidx.room.Room
import com.azinanet.app.GhiLogPhienDo
import com.azinanet.app.QuyTrinhDo
import com.azinanet.app.data.AzinaNetDb
import com.azinanet.app.data.KhoLuotDo
import com.azinanet.app.data.LuotDoEntity
import com.azinanet.app.dongbo.CaiDatState
import com.azinanet.app.dongbo.DongBoMayChu
import com.azinanet.app.dongbo.QuanLyCaiDat
import kotlinx.coroutines.flow.SharingStarted
import kotlinx.coroutines.flow.StateFlow
import kotlinx.coroutines.flow.stateIn
import kotlinx.coroutines.launch

enum class Man { DO, KET_QUA, LICH_SU, CAI_DAT }

/** Trang thai toan app: dieu huong, tien do do, du lieu luot do va cai dat. */
class TrangThaiApp(app: Application) : AndroidViewModel(app) {
    private val db = Room.databaseBuilder(app, AzinaNetDb::class.java, "azinanet.db").build()
    private val khoLuotDo = KhoLuotDo(db.luotDoDao())
    val ghiLog = GhiLogPhienDo(app)
    private val quanLyCaiDat = QuanLyCaiDat(app)
    private val quyTrinhDo = QuyTrinhDo(app, khoLuotDo, ghiLog)

    val caiDat: StateFlow<CaiDatState> = quanLyCaiDat.state
        .stateIn(viewModelScope, SharingStarted.Eagerly, CaiDatState())
    val danhSachLuot: StateFlow<List<LuotDoEntity>> = khoLuotDo.danhSach()
        .stateIn(viewModelScope, SharingStarted.Eagerly, emptyList())

    var manHienTai by mutableStateOf(Man.DO)
        private set
    var luotDangXem by mutableStateOf<LuotDoEntity?>(null)
        private set
    var dangDo by mutableStateOf(false)
        private set
    var tienDo by mutableStateOf<Map<String, String>>(emptyMap())
        private set
    var ketQuaKiemTraServer by mutableStateOf<String?>(null)
        private set

    init {
        // Mo app: vua lich WorkManager (tu gui nen khi toi duoc may chu),
        // vua thu gui truc tiep 1 lan cho cac luot chua gui
        com.azinanet.app.dongbo.DongBoScheduler.lichGui(app)
        viewModelScope.launch { dongBoTatCaCho() }
    }

    fun chuyenMan(man: Man) {
        manHienTai = man
    }

    fun xemLuot(entity: LuotDoEntity) {
        luotDangXem = entity
        manHienTai = Man.KET_QUA
    }

    fun layGoiCuoc(tenNha: String, traVe: (Int?) -> Unit) {
        viewModelScope.launch { traVe(quanLyCaiDat.goiCuocCua(tenNha)) }
    }

    fun batDauDo(tenNha: String, tenKhu: String, khuVuc: String, chiaSe: Boolean, goiCuocMbps: Int?) {
        if (dangDo) return
        dangDo = true
        tienDo = emptyMap()
        viewModelScope.launch {
            try {
                val cd = caiDat.value
                quanLyCaiDat.luuTenNha(tenNha)
                quanLyCaiDat.luuGoiCuoc(tenNha, goiCuocMbps)
                val entity = quyTrinhDo.chay(
                    tenNha = tenNha,
                    tenKhu = tenKhu,
                    khuVucHanhChinh = khuVuc,
                    chiaSeAnDanh = chiaSe,
                    goiCuocMbps = goiCuocMbps,
                    serverUrl = cd.serverUrl,
                    apiKey = cd.apiKey,
                    onTienDo = { phan, trangThai ->
                        tienDo = tienDo + (phan to trangThai)
                    },
                )
                luotDangXem = entity
                manHienTai = Man.KET_QUA
            } finally {
                dangDo = false
            }
        }
    }

    fun guiLai(entity: LuotDoEntity) {
        viewModelScope.launch {
            val cd = caiDat.value
            val ok = DongBoMayChu.guiLuotDo(cd.serverUrl, cd.apiKey, entity.payloadJson)
            if (ok) {
                khoLuotDo.danhDauDaGui(entity)
                luotDangXem = entity.copy(trangThaiDongBo = LuotDoEntity.TRANG_THAI_DA_GUI)
            }
        }
    }

    private suspend fun dongBoTatCaCho() {
        val cd = caiDat.value
        if (cd.serverUrl.isBlank()) return
        for (entity in danhSachLuot.value) {
            if (entity.trangThaiDongBo == LuotDoEntity.TRANG_THAI_CHUA_GUI) {
                if (DongBoMayChu.guiLuotDo(cd.serverUrl, cd.apiKey, entity.payloadJson)) {
                    khoLuotDo.danhDauDaGui(entity)
                }
            }
        }
    }

    fun dongBoThuCong() {
        viewModelScope.launch { dongBoTatCaCho() }
    }

    fun kiemTraServer() {
        ketQuaKiemTraServer = "Đang kiểm tra..."
        viewModelScope.launch {
            val ok = DongBoMayChu.kiemTraKetNoi(caiDat.value.serverUrl)
            ketQuaKiemTraServer = if (ok) {
                "Kết nối được tới máy chủ ✓"
            } else {
                "Chưa kết nối được — kiểm tra địa chỉ, Tailscale và khóa API"
            }
        }
    }

    fun luuCaiDat(serverUrl: String, apiKey: String) {
        viewModelScope.launch {
            quanLyCaiDat.luuServer(serverUrl)
            quanLyCaiDat.luuApiKey(apiKey)
            ketQuaKiemTraServer = "Đã lưu cài đặt"
        }
    }
}
