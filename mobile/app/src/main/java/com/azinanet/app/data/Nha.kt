package com.azinanet.app.data

import androidx.room.Dao
import androidx.room.Delete
import androidx.room.Entity
import androidx.room.Insert
import androidx.room.PrimaryKey
import androidx.room.Query
import androidx.room.Update
import androidx.room.migration.Migration
import androidx.sqlite.db.SupportSQLiteDatabase
import kotlinx.coroutines.flow.Flow
import org.json.JSONObject
import java.util.UUID

/**
 * Ho so 1 nha/modem tren may: dia chi + nha mang + goi cuoc la nguon chuan,
 * luot do chi tham chieu nhaId. maNhaMay (UUID sinh khi tao ho so) la khoa
 * de may chu updateOrCreate ho so — sua ho so tren app thi lan gui sau
 * may chu cap nhat lai, khong tao nha trung.
 */
@Entity(tableName = "nha")
data class NhaEntity(
    @PrimaryKey(autoGenerate = true) val id: Long = 0,
    val maNhaMay: String = UUID.randomUUID().toString(),
    val tenNha: String,
    val duong: String? = null,
    val phuong: String? = null,
    val quan: String,
    val thanhPho: String,
    val nhaMang: String? = null,
    val goiCuocMbps: Int? = null,
) {
    /** Dia chi gop 1 dong: duong, phuong, quan, thanh pho (bo phan rong). */
    fun diaChiGop(): String =
        listOfNotNull(duong, phuong, quan, thanhPho).filter { it.isNotBlank() }.joinToString(", ")

    /** Khu vuc hanh chinh = phuong, quan, thanh pho (khoa tong hop theo khu vuc). */
    fun khuVucHanhChinh(): String =
        listOfNotNull(phuong, quan, thanhPho).filter { it.isNotBlank() }.joinToString(", ")
}

/**
 * Object "nha" gui kem payload luot do — dung schema may chu:
 * {ma_nha_may, ten_nha, duong, phuong, quan, thanh_pho, nha_mang, goi_cuoc_mbps}.
 * Truong nao null thi bo qua (may chu nhan nullable).
 */
fun taoPayloadNha(nha: NhaEntity): JSONObject {
    val obj = JSONObject()
    obj.put("ma_nha_may", nha.maNhaMay)
    obj.put("ten_nha", nha.tenNha)
    nha.duong?.takeIf { it.isNotBlank() }?.let { obj.put("duong", it) }
    nha.phuong?.takeIf { it.isNotBlank() }?.let { obj.put("phuong", it) }
    obj.put("quan", nha.quan)
    obj.put("thanh_pho", nha.thanhPho)
    nha.nhaMang?.takeIf { it.isNotBlank() }?.let { obj.put("nha_mang", it) }
    nha.goiCuocMbps?.let { obj.put("goi_cuoc_mbps", it) }
    return obj
}

@Dao
interface NhaDao {
    @Query("SELECT * FROM nha ORDER BY tenNha ASC")
    fun tatCa(): Flow<List<NhaEntity>>

    @Query("SELECT * FROM nha WHERE id = :id")
    suspend fun theoId(id: Long): NhaEntity?

    @Insert
    suspend fun them(entity: NhaEntity): Long

    @Update
    suspend fun capNhat(entity: NhaEntity)

    @Delete
    suspend fun xoa(entity: NhaEntity)
}

/** Kho luu ho so nha — lop duy nhat UI dung de cham DB nha. */
class KhoNha(private val dao: NhaDao) {
    fun danhSach(): Flow<List<NhaEntity>> = dao.tatCa()
    suspend fun them(entity: NhaEntity): Long = dao.them(entity)
    suspend fun capNhat(entity: NhaEntity) = dao.capNhat(entity)
    suspend fun xoa(entity: NhaEntity) = dao.xoa(entity)
    suspend fun theoId(id: Long): NhaEntity? = dao.theoId(id)
}

/**
 * Migration 1 -> 2: them bang nha + cot nhaId cho luot_do.
 * Migration that (khong dung fallbackToDestructiveMigration) de khong mat
 * cac luot do Billy da do thu tren may.
 */
val MIGRATION_1_2 = object : Migration(1, 2) {
    override fun migrate(db: SupportSQLiteDatabase) {
        db.execSQL(
            "CREATE TABLE IF NOT EXISTS `nha` (" +
                "`id` INTEGER PRIMARY KEY AUTOINCREMENT NOT NULL, " +
                "`maNhaMay` TEXT NOT NULL, " +
                "`tenNha` TEXT NOT NULL, " +
                "`duong` TEXT, " +
                "`phuong` TEXT, " +
                "`quan` TEXT NOT NULL, " +
                "`thanhPho` TEXT NOT NULL, " +
                "`nhaMang` TEXT, " +
                "`goiCuocMbps` INTEGER)",
        )
        db.execSQL("ALTER TABLE `luot_do` ADD COLUMN `nhaId` INTEGER")
    }
}
