package com.azinanet.app.data

import androidx.room.Dao
import androidx.room.Database
import androidx.room.Entity
import androidx.room.Insert
import androidx.room.PrimaryKey
import androidx.room.Query
import androidx.room.RoomDatabase
import androidx.room.Update
import kotlinx.coroutines.flow.Flow

/**
 * 1 luot do luu tren may. Mau do nam trong cot payloadJson (JSON)
 * thay vi bang mau rieng — theo dung thiet ke da chot.
 */
@Entity(tableName = "luot_do")
data class LuotDoEntity(
    @PrimaryKey(autoGenerate = true) val id: Long = 0,
    /** UUID sinh san phia may — may chu dung de chong gui trung. */
    val maLuotDoMay: String = "",
    val thoiGian: Long,
    val tenNha: String,
    val tenKhu: String,
    val khuVucHanhChinh: String? = null,
    val payloadJson: String,
    val ketLuanLop: String,
    val ketLuanTieuDe: String,
    val ketLuanHanhDong: String,
    val diemOnDinh: Double? = null,
    val trangThaiDongBo: String = TRANG_THAI_CHUA_GUI,
    val logFile: String? = null,
    /** Ho so nha (bang nha) ma luot nay thuoc ve; null voi luot tu truoc ban 2. */
    val nhaId: Long? = null,
) {
    companion object {
        const val TRANG_THAI_CHUA_GUI = "chua_gui"
        const val TRANG_THAI_DA_GUI = "da_gui"
    }
}

@Dao
interface LuotDoDao {
    @Query("SELECT * FROM luot_do ORDER BY thoiGian DESC")
    fun tatCa(): Flow<List<LuotDoEntity>>

    @Query("SELECT * FROM luot_do WHERE id = :id")
    suspend fun theoId(id: Long): LuotDoEntity?

    @Query("SELECT * FROM luot_do WHERE trangThaiDongBo = 'chua_gui' ORDER BY thoiGian ASC")
    suspend fun chuaGui(): List<LuotDoEntity>

    @Query("SELECT COUNT(*) FROM luot_do WHERE nhaId = :nhaId")
    suspend fun demTheoNha(nhaId: Long): Int

    @Insert
    suspend fun them(entity: LuotDoEntity): Long

    @Update
    suspend fun capNhat(entity: LuotDoEntity)
}

@Database(entities = [LuotDoEntity::class, NhaEntity::class], version = 2, exportSchema = false)
abstract class AzinaNetDb : RoomDatabase() {
    abstract fun luotDoDao(): LuotDoDao
    abstract fun nhaDao(): NhaDao
}

/** Kho luu luot do — lop duy nhat UI/QuyTrinh dung de cham DB. */
class KhoLuotDo(private val dao: LuotDoDao) {
    fun danhSach(): Flow<List<LuotDoEntity>> = dao.tatCa()
    suspend fun them(entity: LuotDoEntity): Long = dao.them(entity)
    suspend fun theoId(id: Long): LuotDoEntity? = dao.theoId(id)
    suspend fun danhDauDaGui(entity: LuotDoEntity) =
        dao.capNhat(entity.copy(trangThaiDongBo = LuotDoEntity.TRANG_THAI_DA_GUI))

    suspend fun demTheoNha(nhaId: Long): Int = dao.demTheoNha(nhaId)
}
