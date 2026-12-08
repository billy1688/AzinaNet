package com.azinanet.app.doLuong

import android.content.Context
import org.json.JSONObject

/** Boi canh 1 phien do: moi bo do chi doc phan minh can. */
data class BoiCanhDo(
    val context: Context,
    val thoiLuongGiay: Int = 30,
    val serverUrl: String = "",
    val apiKey: String = "",
    val ghiLog: (tag: String, noiDung: String) -> Unit = { _, _ -> },
)

/**
 * Interface chung cua moi bo do (le registry cua du an):
 * moi class chi do DUNG 1 phan va tra ve JSONObject dung khoa cua phan do
 * trong payload gui may chu. Them bo do moi = them class + dang ky o DanhSachBoDo.
 */
interface CongDoLuong {
    fun tenPhan(): String
    suspend fun `do`(boiCanh: BoiCanhDo): JSONObject
}
