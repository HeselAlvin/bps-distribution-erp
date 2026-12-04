@extends('layouts.tabler')

@section('title', 'Pengaturan Perusahaan')
@section('page-title', 'Pengaturan Perusahaan')
@section('page-subtitle', 'Data ini otomatis digunakan sebagai kop dan catatan bawah pada cetakan faktur dot matrix.')

@section('content')
<div class="row row-cards">
    <div class="col-lg-7">
        <form action="{{ route('company-settings.update') }}" method="POST" class="card">
            @csrf
            @method('PUT')

            <div class="card-header">
                <h3 class="card-title">Identitas Usaha (Kop Faktur)</h3>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label required">Nama Perusahaan / Usaha</label>
                    <input type="text" name="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $company->name) }}"
                           placeholder="Contoh: UD. BINTANG PUTRA SELATAN" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Alamat Lengkap</label>
                    <textarea name="address" rows="3"
                              class="form-control @error('address') is-invalid @enderror"
                              placeholder="Alamat lengkap gudang/kantor">{{ old('address', $company->address) }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">No. Telepon / WhatsApp</label>
                        <input type="text" name="phone"
                               class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone', $company->phone) }}"
                               placeholder="0812-xxxx-xxxx">
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">NPWP <span class="text-secondary">(Opsional)</span></label>
                        <input type="text" name="npwp"
                               class="form-control @error('npwp') is-invalid @enderror"
                               value="{{ old('npwp', $company->npwp) }}"
                               placeholder="00.000.000.0-000.000">
                        @error('npwp')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-0">
                    <label class="form-label">Catatan Kaki Faktur (Rekening / Syarat Retur)</label>
                    <textarea name="footer_note" rows="3"
                              class="form-control @error('footer_note') is-invalid @enderror"
                              placeholder="Contoh: Pembayaran transfer ke BCA 1234567890 a.n. ...">{{ old('footer_note', $company->footer_note) }}</textarea>
                    @error('footer_note')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-device-floppy me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    {{-- Pratinjau Kop Faktur --}}
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Pratinjau Kop Faktur (Dot Matrix)</h3>
            </div>
            <div class="card-body">
                <div class="p-3 border rounded bg-light" style="font-family: 'Courier New', monospace; font-size: 13px; color: #000;">
                    <div class="fw-bold fs-4">{{ $company->name }}</div>
                    <div>{{ $company->address ?: '-' }}</div>
                    <div>Telp: {{ $company->phone ?: '-' }}</div>
                    @if ($company->npwp)
                        <div>NPWP: {{ $company->npwp }}</div>
                    @endif
                    <hr class="my-2 border-dark">
                    <div class="small">
                        <strong>Catatan:</strong><br>
                        {!! nl2br(e($company->footer_note ?: '-')) !!}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection