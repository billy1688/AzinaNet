package com.azinanet.app.dongbo

import android.content.Context
import androidx.room.Room
import androidx.work.BackoffPolicy
import androidx.work.Constraints
import androidx.work.CoroutineWorker
import androidx.work.ExistingWorkPolicy
import androidx.work.NetworkType
import androidx.work.OneTimeWorkRequestBuilder
import androidx.work.WorkManager
import androidx.work.WorkerParameters
import com.azinanet.app.data.AzinaNetDb
import com.azinanet.app.data.KhoLuotDo
import kotlinx.coroutines.flow.first
import java.util.concurrent.TimeUnit

/**
 * Worker dong bo OFFLINE-FIRST: chi chay khi co mang (rang buoc WorkManager),
 * va truoc moi dot gui phai kiem tra "toi duoc may chu chua" bang ping-health
 * (dia chi may chu la Tailscale — co Internet chua chac da toi duoc).
 * Chua toi duoc -> Result.retry de WorkManager lui lai theo backoff, khong spam.
 */
class DongBoWorker(context: Context, params: WorkerParameters) : CoroutineWorker(context, params) {
    override suspend fun doWork(): Result {
        val caiDat = QuanLyCaiDat(applicationContext).state.first()
        if (caiDat.serverUrl.isBlank()) return Result.success()
        if (!DongBoMayChu.kiemTraKetNoi(caiDat.serverUrl)) return Result.retry()

        val db = Room.databaseBuilder(applicationContext, AzinaNetDb::class.java, "azinanet.db").build()
        return try {
            val dao = db.luotDoDao()
            val kho = KhoLuotDo(dao)
            var conLoi = false
            for (entity in dao.chuaGui()) {
                val ok = DongBoMayChu.guiLuotDo(caiDat.serverUrl, caiDat.apiKey, entity.payloadJson)
                if (ok) kho.danhDauDaGui(entity) else conLoi = true
            }
            if (conLoi) Result.retry() else Result.success()
        } finally {
            db.close()
        }
    }
}

/** Lich gui dong bo — goi sau khi do xong, khi mo app, hoac khi bam gui tay. */
object DongBoScheduler {
    fun lichGui(context: Context) {
        val rangBuoc = Constraints.Builder()
            .setRequiredNetworkType(NetworkType.CONNECTED)
            .build()
        val yeuCau = OneTimeWorkRequestBuilder<DongBoWorker>()
            .setConstraints(rangBuoc)
            .setBackoffCriteria(BackoffPolicy.EXPONENTIAL, 30, TimeUnit.SECONDS)
            .build()
        WorkManager.getInstance(context.applicationContext)
            .enqueueUniqueWork("azinanet_dong_bo", ExistingWorkPolicy.APPEND_OR_REPLACE, yeuCau)
    }
}
