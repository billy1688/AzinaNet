package com.azinanet.app.ui

import android.Manifest
import android.content.pm.PackageManager
import android.os.Build
import androidx.activity.compose.rememberLauncherForActivityResult
import androidx.activity.result.contract.ActivityResultContracts
import androidx.compose.foundation.clickable
import androidx.compose.foundation.layout.Arrangement
import androidx.compose.foundation.layout.Column
import androidx.compose.foundation.layout.Row
import androidx.compose.foundation.layout.Spacer
import androidx.compose.foundation.layout.fillMaxSize
import androidx.compose.foundation.layout.fillMaxWidth
import androidx.compose.foundation.layout.height
import androidx.compose.foundation.layout.padding
import androidx.compose.foundation.lazy.LazyColumn
import androidx.compose.foundation.lazy.items
import androidx.compose.foundation.rememberScrollState
import androidx.compose.foundation.verticalScroll
import androidx.compose.material3.Button
import androidx.compose.material3.Card
import androidx.compose.material3.CardDefaults
import androidx.compose.material3.DropdownMenuItem
import androidx.compose.material3.ExperimentalMaterial3Api
import androidx.compose.material3.ExposedDropdownMenuBox
import androidx.compose.material3.ExposedDropdownMenuDefaults
import androidx.compose.material3.MaterialTheme
import androidx.compose.material3.NavigationBar
import androidx.compose.material3.NavigationBarItem
import androidx.compose.material3.OutlinedButton
import androidx.compose.material3.OutlinedTextField
import androidx.compose.material3.Scaffold
import androidx.compose.material3.Switch
import androidx.compose.material3.Text
import androidx.compose.material3.TopAppBar
import androidx.compose.runtime.Composable
import androidx.compose.runtime.LaunchedEffect
import androidx.compose.runtime.collectAsState
import androidx.compose.runtime.getValue
import androidx.compose.runtime.mutableStateOf
import androidx.compose.runtime.remember
import androidx.compose.runtime.setValue
import androidx.compose.ui.Alignment
import androidx.compose.ui.Modifier
import androidx.compose.ui.platform.LocalContext
import androidx.compose.ui.text.font.FontFamily
import androidx.compose.ui.text.font.FontWeight
import androidx.compose.ui.text.input.PasswordVisualTransformation
import androidx.compose.ui.unit.dp
import androidx.compose.ui.unit.sp
import androidx.core.content.ContextCompat
import androidx.lifecycle.viewmodel.compose.viewModel
import com.azinanet.app.data.LuotDoEntity
import org.json.JSONObject
import java.text.SimpleDateFormat
import java.util.Date
import java.util.Locale

private val NHAN_PHAN_DO = mapOf(
    "thiet_bi" to "Đánh giá thiết bị",
    "wifi" to "Wi-Fi",
    "ping" to "Ping trong nhà (tới modem)",
    "lan" to "Quét thiết bị trong nhà",
    "toc_do_lan" to "Tốc độ trong nhà (LAN)",
    "ping_internet" to "Ping Internet",
    "toc_do" to "Tốc độ Internet",
    "traceroute" to "Đường truyền ra Internet",
    "dns" to "DNS (mở web)",
)

/** 4 chang tien trinh theo chieu trong -> ngoai, ten tieng thuong. */
private val CAC_CHANG = listOf(
    "Kiểm tra điện thoại" to listOf("thiet_bi"),
    "Kiểm tra modem và Wi-Fi trong nhà" to listOf("wifi", "ping", "lan", "toc_do_lan"),
    "Kiểm tra đường truyền nhà mạng" to listOf("ping_internet", "toc_do", "traceroute"),
    "Kiểm tra dịch vụ (DNS)" to listOf("dns"),
)

private val LUA_CHON_GOI_CUOC: List<Pair<Int?, String>> = listOf(
    null to "Không rõ",
    100 to "100 Mbps",
    150 to "150 Mbps",
    200 to "200 Mbps",
    300 to "300 Mbps",
    500 to "500 Mbps",
    1000 to "1 Gbps",
)

private fun nhanTrangThai(tt: String): String = when (tt) {
    "dang_chay" -> "đang đo…"
    "xong" -> "xong ✓"
    "bo_qua" -> "bỏ qua"
    "loi" -> "lỗi ✗"
    else -> tt
}

@OptIn(ExperimentalMaterial3Api::class)
@Composable
fun AzinaNetApp(vm: TrangThaiApp = viewModel()) {
    Scaffold(
        topBar = { TopAppBar(title = { Text("AzinaNet — Đo và tối ưu mạng nhà") }) },
        bottomBar = {
            NavigationBar {
                NavigationBarItem(
                    selected = vm.manHienTai == Man.DO,
                    onClick = { vm.chuyenMan(Man.DO) },
                    icon = { Text("📶") },
                    label = { Text("Đo") },
                )
                NavigationBarItem(
                    selected = vm.manHienTai == Man.KET_QUA,
                    onClick = { if (vm.luotDangXem != null) vm.chuyenMan(Man.KET_QUA) },
                    icon = { Text("📋") },
                    label = { Text("Kết quả") },
                )
                NavigationBarItem(
                    selected = vm.manHienTai == Man.LICH_SU,
                    onClick = { vm.chuyenMan(Man.LICH_SU) },
                    icon = { Text("🕘") },
                    label = { Text("Lịch sử") },
                )
                NavigationBarItem(
                    selected = vm.manHienTai == Man.CAI_DAT,
                    onClick = { vm.chuyenMan(Man.CAI_DAT) },
                    icon = { Text("⚙") },
                    label = { Text("Cài đặt") },
                )
            }
        },
    ) { padding ->
        Column(Modifier.fillMaxSize().padding(padding)) {
            when (vm.manHienTai) {
                Man.DO -> ManHinhDo(vm)
                Man.KET_QUA -> vm.luotDangXem?.let { ManHinhKetQua(vm, it) }
                    ?: Text("Chưa có lượt đo nào. Hãy bấm Đo trước.", Modifier.padding(16.dp))
                Man.LICH_SU -> ManHinhLichSu(vm)
                Man.CAI_DAT -> ManHinhCaiDat(vm)
            }
        }
    }
}

@OptIn(ExperimentalMaterial3Api::class)
@Composable
private fun ManHinhDo(vm: TrangThaiApp) {
    val context = LocalContext.current
    val caiDat by vm.caiDat.collectAsState()
    var tenNha by remember { mutableStateOf("") }
    var tenKhu by remember { mutableStateOf("") }
    var khuVuc by remember { mutableStateOf("") }
    var chiaSe by remember { mutableStateOf(false) }
    var goiCuoc by remember { mutableStateOf<Int?>(null) }
    var moMenuGoiCuoc by remember { mutableStateOf(false) }
    LaunchedEffect(caiDat.tenNhaNho) {
        if (tenNha.isEmpty() && caiDat.tenNhaNho.isNotEmpty()) tenNha = caiDat.tenNhaNho
    }
    // Goi cuoc nho theo tung Nha: doi ten nha la tai lai lua chon da nho
    LaunchedEffect(tenNha) {
        if (tenNha.isNotBlank()) vm.layGoiCuoc(tenNha) { goiCuoc = it }
    }

    fun coQuyen(): Boolean =
        ContextCompat.checkSelfPermission(context, Manifest.permission.ACCESS_FINE_LOCATION) ==
            PackageManager.PERMISSION_GRANTED
    var daCoQuyen by remember { mutableStateOf(coQuyen()) }
    val xinQuyen = rememberLauncherForActivityResult(
        ActivityResultContracts.RequestMultiplePermissions(),
    ) { daCoQuyen = coQuyen() }

    fun capQuyen() {
        val ds = mutableListOf(Manifest.permission.ACCESS_FINE_LOCATION)
        if (Build.VERSION.SDK_INT >= 33) ds.add(Manifest.permission.NEARBY_WIFI_DEVICES)
        xinQuyen.launch(ds.toTypedArray())
    }

    Column(
        Modifier.fillMaxSize().verticalScroll(rememberScrollState()).padding(16.dp),
        verticalArrangement = Arrangement.spacedBy(12.dp),
    ) {
        Text(
            "Đo mạng tại đúng chỗ bạn đang đứng. Cầm điện thoại đi từng phòng và đo — " +
                "app sẽ cho biết chậm là do thiết bị, do Wi-Fi trong nhà hay do nhà mạng.",
            style = MaterialTheme.typography.bodyMedium,
        )
        OutlinedTextField(
            value = tenNha,
            onValueChange = { tenNha = it },
            label = { Text("Nhà (ví dụ: Nhà tôi, Nhà bạn An)") },
            modifier = Modifier.fillMaxWidth(),
            singleLine = true,
        )
        OutlinedTextField(
            value = tenKhu,
            onValueChange = { tenKhu = it },
            label = { Text("Khu vực trong nhà (ví dụ: Phòng khách)") },
            modifier = Modifier.fillMaxWidth(),
            singleLine = true,
        )
        OutlinedTextField(
            value = khuVuc,
            onValueChange = { khuVuc = it },
            label = { Text("Quận/Thành phố (không bắt buộc)") },
            modifier = Modifier.fillMaxWidth(),
            singleLine = true,
        )
        ExposedDropdownMenuBox(
            expanded = moMenuGoiCuoc,
            onExpandedChange = { moMenuGoiCuoc = it },
        ) {
            OutlinedTextField(
                value = LUA_CHON_GOI_CUOC.firstOrNull { it.first == goiCuoc }?.second ?: "Không rõ",
                onValueChange = {},
                readOnly = true,
                label = { Text("Tốc độ gói cước đang dùng") },
                trailingIcon = { ExposedDropdownMenuDefaults.TrailingIcon(expanded = moMenuGoiCuoc) },
                modifier = Modifier.fillMaxWidth().menuAnchor(),
                singleLine = true,
            )
            ExposedDropdownMenu(
                expanded = moMenuGoiCuoc,
                onDismissRequest = { moMenuGoiCuoc = false },
            ) {
                for ((giaTri, nhan) in LUA_CHON_GOI_CUOC) {
                    DropdownMenuItem(
                        text = { Text(nhan) },
                        onClick = {
                            goiCuoc = giaTri
                            moMenuGoiCuoc = false
                        },
                    )
                }
            }
        }
        Row(verticalAlignment = Alignment.CenterVertically) {
            Switch(checked = chiaSe, onCheckedChange = { chiaSe = it })
            Text(
                "Chia sẻ ẩn danh giúp gợi ý nhà mạng theo khu vực",
                Modifier.padding(start = 8.dp),
                style = MaterialTheme.typography.bodyMedium,
            )
        }
        if (!daCoQuyen) {
            Card(colors = CardDefaults.cardColors(containerColor = MaterialTheme.colorScheme.errorContainer)) {
                Column(Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(8.dp)) {
                    Text(
                        "App cần quyền Vị trí để đọc tên Wi-Fi và quét các mạng xung quanh " +
                            "(đây là quy định của Android, app không theo dõi vị trí của bạn).",
                        style = MaterialTheme.typography.bodyMedium,
                    )
                    Button(onClick = { capQuyen() }) { Text("Cấp quyền") }
                }
            }
        }
        Button(
            onClick = {
                vm.batDauDo(
                    tenNha.ifBlank { "Nhà tôi" },
                    tenKhu.ifBlank { "Chưa ghi" },
                    khuVuc,
                    chiaSe,
                    goiCuoc,
                )
            },
            enabled = !vm.dangDo && daCoQuyen,
            modifier = Modifier.fillMaxWidth().height(60.dp),
        ) {
            Text(if (vm.dangDo) "Đang đo…" else "Đo và kiểm tra", fontSize = 20.sp, fontWeight = FontWeight.Bold)
        }
        if (vm.dangDo || vm.tienDo.isNotEmpty()) {
            Card(Modifier.fillMaxWidth()) {
                Column(Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(6.dp)) {
                    Text("Tiến độ đo", fontWeight = FontWeight.Bold)
                    for ((tenChang, cacPhan) in CAC_CHANG) {
                        Text(tenChang, fontWeight = FontWeight.SemiBold, color = MaterialTheme.colorScheme.primary)
                        for (phan in cacPhan) {
                            Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween) {
                                Text("  " + (NHAN_PHAN_DO[phan] ?: phan))
                                Text(vm.tienDo[phan]?.let { nhanTrangThai(it) } ?: "chờ")
                            }
                        }
                    }
                }
            }
        }
        Text(
            "Một lượt đo mất khoảng 1–2 phút. Hãy đứng yên tại chỗ cần kiểm tra trong lúc đo.",
            style = MaterialTheme.typography.bodySmall,
        )
    }
}

@Composable
private fun ManHinhKetQua(vm: TrangThaiApp, entity: LuotDoEntity) {
    val payload = remember(entity.id) { try { JSONObject(entity.payloadJson) } catch (e: Exception) { JSONObject() } }
    var xemChiTiet by remember { mutableStateOf(false) }
    var noiDungLog by remember { mutableStateOf("") }
    LaunchedEffect(xemChiTiet) {
        if (xemChiTiet) noiDungLog = vm.ghiLog.docLog(entity.logFile)
    }
    Column(
        Modifier.fillMaxSize().verticalScroll(rememberScrollState()).padding(16.dp),
        verticalArrangement = Arrangement.spacedBy(12.dp),
    ) {
        Text("${entity.tenNha} · ${entity.tenKhu}", style = MaterialTheme.typography.titleMedium)
        Card(
            Modifier.fillMaxWidth(),
            colors = CardDefaults.cardColors(containerColor = MaterialTheme.colorScheme.primaryContainer),
        ) {
            Column(Modifier.padding(16.dp), verticalArrangement = Arrangement.spacedBy(8.dp)) {
                Text(entity.ketLuanTieuDe, style = MaterialTheme.typography.titleLarge, fontWeight = FontWeight.Bold)
                entity.ketLuanHanhDong.lines().filter { it.isNotBlank() }.forEach {
                    Text("• $it", style = MaterialTheme.typography.bodyMedium)
                }
            }
        }
        Card(Modifier.fillMaxWidth()) {
            Column(Modifier.padding(16.dp), verticalArrangement = Arrangement.spacedBy(6.dp)) {
                Text("Các số chính", fontWeight = FontWeight.Bold)
                entity.diemOnDinh?.let { Text("Điểm ổn định (tại máy): ${lamDep(it)} / 100") }
                so(payload, "toc_do_tai_xuong_mbps")?.let { Text("Tốc độ tải xuống: ${lamDep(it)} Mbps") }
                so(payload, "toc_do_tai_len_mbps")?.let { Text("Tốc độ tải lên: ${lamDep(it)} Mbps") }
                so(payload, "toc_do_lan_xuong_mbps")?.let { Text("Tốc độ trong nhà (LAN) xuống: ${lamDep(it)} Mbps") }
                so(payload, "ping_tb_ms")?.let { Text("Ping trong nhà: ${lamDep(it)} ms") }
                so(payload, "ping_internet_ms")?.let { Text("Ping Internet: ${lamDep(it)} ms") }
                so(payload, "dns_ms")?.let { Text("DNS: ${lamDep(it)} ms") }
                so(payload, "cuong_do_song_dbm")?.let { Text("Sóng Wi-Fi: ${lamDep(it)} dBm") }
            }
        }
        Row(verticalAlignment = Alignment.CenterVertically, horizontalArrangement = Arrangement.spacedBy(8.dp)) {
            val daGui = entity.trangThaiDongBo == LuotDoEntity.TRANG_THAI_DA_GUI
            Text(if (daGui) "Đã gửi về máy chủ ✓" else "Chưa gửi về máy chủ")
            if (!daGui) {
                Button(onClick = { vm.guiLai(entity) }) { Text("Gửi về máy chủ") }
            }
        }
        OutlinedButton(onClick = { xemChiTiet = !xemChiTiet }, modifier = Modifier.fillMaxWidth()) {
            Text(if (xemChiTiet) "Ẩn chi tiết" else "Xem chi tiết (toàn bộ số đo và log)")
        }
        if (xemChiTiet) {
            Text("Dữ liệu đo đầy đủ", fontWeight = FontWeight.Bold)
            Text(
                try { payload.toString(2) } catch (e: Exception) { entity.payloadJson },
                fontFamily = FontFamily.Monospace,
                style = MaterialTheme.typography.bodySmall,
            )
            Text("Log phiên đo", fontWeight = FontWeight.Bold)
            Text(
                noiDungLog.ifBlank { "(không có log)" },
                fontFamily = FontFamily.Monospace,
                style = MaterialTheme.typography.bodySmall,
            )
        }
    }
}

@Composable
private fun ManHinhLichSu(vm: TrangThaiApp) {
    val danhSach by vm.danhSachLuot.collectAsState()
    Column(Modifier.fillMaxSize().padding(16.dp)) {
        Row(Modifier.fillMaxWidth(), horizontalArrangement = Arrangement.SpaceBetween, verticalAlignment = Alignment.CenterVertically) {
            Text("Các lượt đã đo trên máy này", style = MaterialTheme.typography.titleMedium)
            OutlinedButton(onClick = { vm.dongBoThuCong() }) { Text("Đồng bộ") }
        }
        Spacer(Modifier.height(8.dp))
        if (danhSach.isEmpty()) {
            Text("Chưa có lượt đo nào.")
        }
        LazyColumn(verticalArrangement = Arrangement.spacedBy(8.dp)) {
            items(danhSach) { entity ->
                Card(
                    Modifier.fillMaxWidth().clickable { vm.xemLuot(entity) },
                ) {
                    Column(Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(4.dp)) {
                        Text("${entity.tenNha} · ${entity.tenKhu}", fontWeight = FontWeight.Bold)
                        Text(entity.ketLuanTieuDe, style = MaterialTheme.typography.bodyMedium)
                        val gio = SimpleDateFormat("HH:mm dd/MM/yyyy", Locale.getDefault()).format(Date(entity.thoiGian))
                        val gui = if (entity.trangThaiDongBo == LuotDoEntity.TRANG_THAI_DA_GUI) "đã gửi" else "chưa gửi"
                        Text("$gio · $gui", style = MaterialTheme.typography.bodySmall)
                    }
                }
            }
        }
    }
}

@Composable
private fun ManHinhCaiDat(vm: TrangThaiApp) {
    val caiDat by vm.caiDat.collectAsState()
    var server by remember { mutableStateOf("") }
    var khoa by remember { mutableStateOf("") }
    LaunchedEffect(caiDat.serverUrl, caiDat.apiKey) {
        if (server.isEmpty()) server = caiDat.serverUrl
        if (khoa.isEmpty()) khoa = caiDat.apiKey
    }
    Column(
        Modifier.fillMaxSize().verticalScroll(rememberScrollState()).padding(16.dp),
        verticalArrangement = Arrangement.spacedBy(12.dp),
    ) {
        Text("Máy chủ AzinaNet", style = MaterialTheme.typography.titleMedium)
        Text(
            "Địa chỉ mặc định là đường Tailscale của máy chủ — đo ở nhà bạn bè " +
                "(không có máy chủ trong mạng) vẫn gửi được khi điện thoại bật Tailscale.",
            style = MaterialTheme.typography.bodyMedium,
        )
        OutlinedTextField(
            value = server,
            onValueChange = { server = it },
            label = { Text("Địa chỉ máy chủ") },
            modifier = Modifier.fillMaxWidth(),
            singleLine = true,
        )
        OutlinedTextField(
            value = khoa,
            onValueChange = { khoa = it },
            label = { Text("Khóa API (lấy ở file azinanet-api-key.txt trên máy chủ)") },
            modifier = Modifier.fillMaxWidth(),
            singleLine = true,
            visualTransformation = PasswordVisualTransformation(),
        )
        Button(onClick = { vm.luuCaiDat(server, khoa) }, modifier = Modifier.fillMaxWidth()) {
            Text("Lưu cài đặt")
        }
        OutlinedButton(onClick = { vm.kiemTraServer() }, modifier = Modifier.fillMaxWidth()) {
            Text("Kiểm tra kết nối máy chủ")
        }
        vm.ketQuaKiemTraServer?.let { Text(it, style = MaterialTheme.typography.bodyMedium) }
    }
}

private fun so(payload: JSONObject, khoa: String): Double? =
    if (payload.has(khoa) && !payload.isNull(khoa)) payload.optDouble(khoa) else null

private fun lamDep(x: Double): String =
    if (x == x.toLong().toDouble()) x.toLong().toString() else String.format(Locale.US, "%.1f", x)
