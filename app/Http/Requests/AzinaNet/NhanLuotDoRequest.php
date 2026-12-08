<?php

namespace App\Http\Requests\AzinaNet;

use App\Services\AzinaNet\GhiLogLuotDo;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Kiem tra payload luot do tu dien thoai.
 *
 * Moi phan cua payload (mau_do, mang_hang_xom, thiet_bi_lan, dns_ms, toc_do...)
 * deu doc lap tuy chon: gui phan nao xu ly phan do. Chi ten_khu la bat buoc.
 * Payload sai thi ghi RESULT: FAIL vao log nhan loi truoc khi tra 422.
 */
class NhanLuotDoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'ten_khu' => ['required', 'string', 'max:255'],
            'ten_thiet_bi' => ['nullable', 'string', 'max:255'],
            'ssid' => ['nullable', 'string', 'max:255'],
            'bssid' => ['nullable', 'string', 'max:255'],
            'bang_tan' => ['nullable', 'string', 'max:50'],
            'kenh' => ['nullable', 'integer', 'min:0'],
            'cuong_do_song_dbm' => ['nullable', 'numeric'],
            'toc_do_tai_xuong_mbps' => ['nullable', 'numeric', 'min:0'],
            'toc_do_tai_len_mbps' => ['nullable', 'numeric', 'min:0'],
            'toc_do_tai_xuong_lai_mbps' => ['nullable', 'numeric', 'min:0'],
            'ping_tb_ms' => ['nullable', 'numeric', 'min:0'],
            'jitter_tb_ms' => ['nullable', 'numeric', 'min:0'],
            'ti_le_mat_goi' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'dns_ms' => ['nullable', 'numeric', 'min:0'],
            'dns_ung_vien_ms' => ['nullable', 'numeric', 'min:0'],
            'bat_dau_luc' => ['nullable', 'date'],
            'ket_thuc_luc' => ['nullable', 'date'],
            'mau_do' => ['nullable', 'array', 'max:500'],
            'mau_do.*.thoi_diem' => ['nullable', 'date'],
            'mau_do.*.ping_ms' => ['nullable', 'numeric', 'min:0'],
            'mau_do.*.mat_goi' => ['nullable', 'boolean'],
            'mau_do.*.cuong_do_song_dbm' => ['nullable', 'numeric'],
            'mau_do.*.toc_do_lien_ket_mbps' => ['nullable', 'numeric', 'min:0'],
            'mang_hang_xom' => ['nullable', 'array', 'max:200'],
            'mang_hang_xom.*.ssid' => ['required', 'string', 'max:255'],
            'mang_hang_xom.*.bssid' => ['nullable', 'string', 'max:255'],
            'mang_hang_xom.*.bang_tan' => ['nullable', 'string', 'max:50'],
            'mang_hang_xom.*.kenh' => ['nullable', 'integer', 'min:0'],
            'mang_hang_xom.*.cuong_do_song_dbm' => ['nullable', 'numeric'],
            'thiet_bi_lan' => ['nullable', 'array', 'max:500'],
            'thiet_bi_lan.*.ten' => ['nullable', 'string', 'max:255'],
            'thiet_bi_lan.*.dia_chi_ip' => ['required', 'string', 'max:45'],
            'thiet_bi_lan.*.dia_chi_mac' => ['required', 'string', 'max:255'],
            'thiet_bi_lan.*.hang_san_xuat' => ['nullable', 'string', 'max:255'],
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        app(GhiLogLuotDo::class)->ghiNhanLoi(implode('; ', $validator->errors()->all()));
        parent::failedValidation($validator);
    }
}
