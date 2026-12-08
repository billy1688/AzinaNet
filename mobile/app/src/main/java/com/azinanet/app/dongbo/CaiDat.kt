package com.azinanet.app.dongbo

import android.content.Context
import androidx.datastore.preferences.core.edit
import androidx.datastore.preferences.core.stringPreferencesKey
import androidx.datastore.preferences.preferencesDataStore
import kotlinx.coroutines.flow.Flow
import kotlinx.coroutines.flow.map

private val Context.dataStore by preferencesDataStore(name = "azinanet_caidat")

data class CaiDatState(
    val serverUrl: String = MAC_DINH_SERVER,
    val apiKey: String = "",
) {
    companion object {
        // Duong Tailscale cua may Mint — do o nha ban be khong co Mint trong LAN
        // nen mac dinh phai di duong nay. Nguoi dung sua duoc trong man Cai dat.
        const val MAC_DINH_SERVER = "http://100.68.219.11:8764"
    }
}

/**
 * Quan ly cai dat bang DataStore. Khoa API chi luu tren may nguoi dung,
 * KHONG hardcode trong code/APK.
 */
class QuanLyCaiDat(private val context: Context) {
    private val keyServer = stringPreferencesKey("server_url")
    private val keyApi = stringPreferencesKey("api_key")

    val state: Flow<CaiDatState> = context.dataStore.data.map { pref ->
        CaiDatState(
            serverUrl = pref[keyServer] ?: CaiDatState.MAC_DINH_SERVER,
            apiKey = pref[keyApi] ?: "",
        )
    }

    suspend fun luuServer(url: String) {
        context.dataStore.edit { it[keyServer] = url.trim() }
    }

    suspend fun luuApiKey(key: String) {
        context.dataStore.edit { it[keyApi] = key.trim() }
    }

}
