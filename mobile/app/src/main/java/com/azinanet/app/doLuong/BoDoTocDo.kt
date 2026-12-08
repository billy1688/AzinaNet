package com.azinanet.app.doLuong

import org.json.JSONObject

/** Bo do TOC DO Internet qua Cloudflare speed test (byte that / thoi gian that). */
class BoDoTocDo : CongDoLuong {
    override fun tenPhan(): String = "toc_do"

    override suspend fun `do`(boiCanh: BoiCanhDo): JSONObject {
        boiCanh.ghiLog("TOC-DO", "Đo tải xuống qua Cloudflare (15MB)...")
        val xuong = DoTocDoHttp.taiXuong("https://speed.cloudflare.com/__down?bytes=15000000")
        boiCanh.ghiLog("TOC-DO", "Tải xuống $xuong Mbps, đo tải lên (8MB)...")
        val len = DoTocDoHttp.taiLen("https://speed.cloudflare.com/__up", 8_000_000)
        boiCanh.ghiLog("TOC-DO", "Tải lên $len Mbps")
        val ketQua = JSONObject()
        ketQua.put("toc_do_tai_xuong_mbps", xuong)
        ketQua.put("toc_do_tai_len_mbps", len)
        return ketQua
    }
}
