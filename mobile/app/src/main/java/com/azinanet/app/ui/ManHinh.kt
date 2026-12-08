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
import com.azinanet.app.data.NhaEntity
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

private val LUA_CHON_NHA_MANG = listOf("VNPT", "Viettel", "FPT", "CMC", "SCTV", "Khác")

private fun nhanGoiCuoc(goiCuocMbps: Int?): String =
    LUA_CHON_GOI_CUOC.firstOrNull { it.first == goiCuocMbps }?.second ?: "Không rõ"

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
                    selected = vm.manHienTai == Man.NHA,
                    onClick = { vm.chuyenMan(Man.NHA) },
                    icon = { Text("🏠") },
                    label = { Text("Nhà") },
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
                Man.NHA -> ManHinhNha(vm)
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
    val danhSachNha by vm.danhSachNha.collectAsState()
    var nhaChonId by remember { mutableStateOf<Long?>(null) }
    var moMenuNha by remember { mutableStateOf(false) }
    var tenKhu by remember { mutableStateOf("") }
    var chiaSe by remember { mutableStateOf(false) }
    val nhaChon = danhSachNha.firstOrNull { it.id == nhaChonId } ?: danhSachNha.firstOrNull()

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
        if (danhSachNha.isEmpty()) {
            Card(colors = CardDefaults.cardColors(containerColor = MaterialTheme.colorScheme.secondaryContainer)) {
                Column(Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(8.dp)) {
                    Text(
                        "Chưa có hồ sơ nhà nào. Mỗi modem/nhà cần 1 hồ sơ (địa chỉ, nhà mạng, gói cước) " +
                            "để lượt đo biết đường truyền thuộc khu vực nào.",
                        style = MaterialTheme.typography.bodyMedium,
                    )
                    Button(onClick = { vm.chuyenMan(Man.NHA) }) { Text("Thêm nhà đầu tiên") }
                }
            }
        } else {
            ExposedDropdownMenuBox(
                expanded = moMenuNha,
                onExpandedChange = { moMenuNha = it },
            ) {
                OutlinedTextField(
                    value = nhaChon?.tenNha ?: "",
                    onValueChange = {},
                    readOnly = true,
                    label = { Text("Nhà / modem đang đo") },
                    trailingIcon = { ExposedDropdownMenuDefaults.TrailingIcon(expanded = moMenuNha) },
                    modifier = Modifier.fillMaxWidth().menuAnchor(),
                    singleLine = true,
                )
                ExposedDropdownMenu(
                    expanded = moMenuNha,
                    onDismissRequest = { moMenuNha = false },
                ) {
                    for (nha in danhSachNha) {
                        DropdownMenuItem(
                            text = { Text(nha.tenNha) },
                            onClick = {
                                nhaChonId = nha.id
                                moMenuNha = false
                            },
                        )
                    }
                }
            }
            nhaChon?.let { nha ->
                Text(
                    listOf(
                        nha.diaChiGop(),
                        nha.nhaMang?.takeIf { it.isNotBlank() },
                        "Gói " + nhanGoiCuoc(nha.goiCuocMbps),
                    ).filterNotNull().joinToString(" · "),
                    style = MaterialTheme.typography.bodySmall,
                )
            }
        }
        OutlinedTextField(
            value = tenKhu,
            onValueChange = { tenKhu = it },
            label = { Text("Khu vực trong nhà (ví dụ: Phòng khách)") },
            modifier = Modifier.fillMaxWidth(),
            singleLine = true,
        )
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
                nhaChon?.let { vm.batDauDo(it, tenKhu.ifBlank { "Chưa ghi" }, chiaSe) }
            },
            enabled = !vm.dangDo && daCoQuyen && nhaChon != null,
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

@OptIn(ExperimentalMaterial3Api::class)
@Composable
private fun ManHinhNha(vm: TrangThaiApp) {
    val danhSachNha by vm.danhSachNha.collectAsState()
    // Form: dangSua = null la dang them moi; dangSuaId giu ho so dang sua
    var dangMoForm by remember { mutableStateOf(false) }
    var dangSuaId by remember { mutableStateOf<Long?>(null) }
    var fTenNha by remember { mutableStateOf("") }
    var fDuong by remember { mutableStateOf("") }
    var fPhuong by remember { mutableStateOf("") }
    var fQuan by remember { mutableStateOf("") }
    var fThanhPho by remember { mutableStateOf("") }
    var fNhaMangChon by remember { mutableStateOf<String?>(null) }
    var fNhaMangKhac by remember { mutableStateOf("") }
    var moMenuNhaMang by remember { mutableStateOf(false) }
    var fGoiCuoc by remember { mutableStateOf<Int?>(null) }
    var moMenuGoiCuoc by remember { mutableStateOf(false) }
    var loiForm by remember { mutableStateOf<String?>(null) }
    var thongBaoXoa by remember { mutableStateOf<String?>(null) }

    fun moFormMoi() {
        dangSuaId = null
        fTenNha = ""; fDuong = ""; fPhuong = ""; fQuan = ""; fThanhPho = ""
        fNhaMangChon = null; fNhaMangKhac = ""; fGoiCuoc = null
        loiForm = null
        dangMoForm = true
    }

    fun moFormSua(nha: NhaEntity) {
        dangSuaId = nha.id
        fTenNha = nha.tenNha
        fDuong = nha.duong ?: ""
        fPhuong = nha.phuong ?: ""
        fQuan = nha.quan
        fThanhPho = nha.thanhPho
        val nm = nha.nhaMang?.takeIf { it.isNotBlank() }
        if (nm == null) {
            fNhaMangChon = null; fNhaMangKhac = ""
        } else if (nm in LUA_CHON_NHA_MANG && nm != "Khác") {
            fNhaMangChon = nm; fNhaMangKhac = ""
        } else {
            fNhaMangChon = "Khác"; fNhaMangKhac = nm
        }
        fGoiCuoc = nha.goiCuocMbps
        loiForm = null
        dangMoForm = true
    }

    fun luuForm() {
        if (fTenNha.isBlank() || fQuan.isBlank() || fThanhPho.isBlank()) {
            loiForm = "Cần nhập đủ: Tên nhà, Quận/Huyện và Tỉnh/Thành phố."
            return
        }
        val nhaMangThuc = when (fNhaMangChon) {
            null -> null
            "Khác" -> fNhaMangKhac.trim().ifBlank { null }
            else -> fNhaMangChon
        }
        val idCu = dangSuaId
        if (idCu == null) {
            vm.themNha(
                NhaEntity(
                    tenNha = fTenNha.trim(),
                    duong = fDuong.trim().ifBlank { null },
                    phuong = fPhuong.trim().ifBlank { null },
                    quan = fQuan.trim(),
                    thanhPho = fThanhPho.trim(),
                    nhaMang = nhaMangThuc,
                    goiCuocMbps = fGoiCuoc,
                ),
            ) { dangMoForm = false }
        } else {
            val goc = danhSachNha.firstOrNull { it.id == idCu } ?: return
            vm.suaNha(
                goc.copy(
                    tenNha = fTenNha.trim(),
                    duong = fDuong.trim().ifBlank { null },
                    phuong = fPhuong.trim().ifBlank { null },
                    quan = fQuan.trim(),
                    thanhPho = fThanhPho.trim(),
                    nhaMang = nhaMangThuc,
                    goiCuocMbps = fGoiCuoc,
                ),
            ) { dangMoForm = false }
        }
    }

    Column(
        Modifier.fillMaxSize().verticalScroll(rememberScrollState()).padding(16.dp),
        verticalArrangement = Arrangement.spacedBy(12.dp),
    ) {
        Text("Hồ sơ nhà / modem", style = MaterialTheme.typography.titleMedium)
        Text(
            "Mỗi nhà 1 hồ sơ: địa chỉ là khóa để máy chủ tổng hợp đường truyền theo khu vực, " +
                "nhà mạng và gói cước khai 1 lần tại đây.",
            style = MaterialTheme.typography.bodyMedium,
        )
        if (danhSachNha.isEmpty() && !dangMoForm) {
            Text("Chưa có hồ sơ nhà nào.")
        }
        for (nha in danhSachNha) {
            Card(Modifier.fillMaxWidth()) {
                Column(Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(4.dp)) {
                    Text(nha.tenNha, fontWeight = FontWeight.Bold)
                    Text(nha.diaChiGop(), style = MaterialTheme.typography.bodyMedium)
                    Text(
                        listOfNotNull(
                            nha.nhaMang?.takeIf { it.isNotBlank() },
                            "Gói " + nhanGoiCuoc(nha.goiCuocMbps),
                        ).joinToString(" · "),
                        style = MaterialTheme.typography.bodySmall,
                    )
                    Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                        OutlinedButton(onClick = { moFormSua(nha) }) { Text("Sửa") }
                        OutlinedButton(
                            onClick = {
                                vm.xoaNha(nha) { ok ->
                                    thongBaoXoa = if (ok) {
                                        "Đã xóa nhà \"${nha.tenNha}\"."
                                    } else {
                                        "Nhà \"${nha.tenNha}\" đã có lượt đo nên không xóa được — " +
                                            "dữ liệu đo của nhà được giữ nguyên."
                                    }
                                }
                            },
                        ) { Text("Xóa") }
                    }
                }
            }
        }
        thongBaoXoa?.let { Text(it, style = MaterialTheme.typography.bodyMedium) }
        if (!dangMoForm) {
            Button(onClick = { moFormMoi() }, modifier = Modifier.fillMaxWidth()) {
                Text("Thêm nhà")
            }
        } else {
            Card(Modifier.fillMaxWidth()) {
                Column(Modifier.padding(12.dp), verticalArrangement = Arrangement.spacedBy(10.dp)) {
                    Text(
                        if (dangSuaId == null) "Thêm nhà mới" else "Sửa hồ sơ nhà",
                        fontWeight = FontWeight.Bold,
                    )
                    OutlinedTextField(
                        value = fTenNha,
                        onValueChange = { fTenNha = it },
                        label = { Text("Tên nhà (ví dụ: Nhà tôi, Nhà bạn An) *") },
                        modifier = Modifier.fillMaxWidth(),
                        singleLine = true,
                    )
                    OutlinedTextField(
                        value = fDuong,
                        onValueChange = { fDuong = it },
                        label = { Text("Đường (không bắt buộc)") },
                        modifier = Modifier.fillMaxWidth(),
                        singleLine = true,
                    )
                    OutlinedTextField(
                        value = fPhuong,
                        onValueChange = { fPhuong = it },
                        label = { Text("Phường / Xã") },
                        modifier = Modifier.fillMaxWidth(),
                        singleLine = true,
                    )
                    OutlinedTextField(
                        value = fQuan,
                        onValueChange = { fQuan = it },
                        label = { Text("Quận / Huyện *") },
                        modifier = Modifier.fillMaxWidth(),
                        singleLine = true,
                    )
                    OutlinedTextField(
                        value = fThanhPho,
                        onValueChange = { fThanhPho = it },
                        label = { Text("Tỉnh / Thành phố *") },
                        modifier = Modifier.fillMaxWidth(),
                        singleLine = true,
                    )
                    ExposedDropdownMenuBox(
                        expanded = moMenuNhaMang,
                        onExpandedChange = { moMenuNhaMang = it },
                    ) {
                        OutlinedTextField(
                            value = fNhaMangChon ?: "Chưa chọn",
                            onValueChange = {},
                            readOnly = true,
                            label = { Text("Nhà mạng") },
                            trailingIcon = { ExposedDropdownMenuDefaults.TrailingIcon(expanded = moMenuNhaMang) },
                            modifier = Modifier.fillMaxWidth().menuAnchor(),
                            singleLine = true,
                        )
                        ExposedDropdownMenu(
                            expanded = moMenuNhaMang,
                            onDismissRequest = { moMenuNhaMang = false },
                        ) {
                            for (nm in LUA_CHON_NHA_MANG) {
                                DropdownMenuItem(
                                    text = { Text(nm) },
                                    onClick = {
                                        fNhaMangChon = nm
                                        moMenuNhaMang = false
                                    },
                                )
                            }
                        }
                    }
                    if (fNhaMangChon == "Khác") {
                        OutlinedTextField(
                            value = fNhaMangKhac,
                            onValueChange = { fNhaMangKhac = it },
                            label = { Text("Tên nhà mạng khác") },
                            modifier = Modifier.fillMaxWidth(),
                            singleLine = true,
                        )
                    }
                    ExposedDropdownMenuBox(
                        expanded = moMenuGoiCuoc,
                        onExpandedChange = { moMenuGoiCuoc = it },
                    ) {
                        OutlinedTextField(
                            value = nhanGoiCuoc(fGoiCuoc),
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
                                        fGoiCuoc = giaTri
                                        moMenuGoiCuoc = false
                                    },
                                )
                            }
                        }
                    }
                    loiForm?.let {
                        Text(it, color = MaterialTheme.colorScheme.error, style = MaterialTheme.typography.bodyMedium)
                    }
                    Row(horizontalArrangement = Arrangement.spacedBy(8.dp)) {
                        Button(onClick = { luuForm() }) { Text("Lưu hồ sơ") }
                        OutlinedButton(onClick = { dangMoForm = false }) { Text("Hủy") }
                    }
                }
            }
        }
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
