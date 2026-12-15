<div class="form-group">
    <label for="title">Nama Portofolio *</label>
    <input class="form-control" id="title" name="title" required
           value="{{ old('title', $portfolio?->title) }}"
           placeholder="Contoh: Website Sistem Informasi">
    @error('title') <small class="error">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label for="type">Jenis Portofolio *</label>
    <select class="form-control" id="type" name="type" required>
        @foreach(['proyek' => 'Proyek', 'sertifikat' => 'Sertifikat', 'pengalaman' => 'Pengalaman'] as $value => $label)
            <option value="{{ $value }}" @selected(old('type', $portfolio?->type ?? 'proyek') === $value)>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('type') <small class="error">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label for="description">Deskripsi</label>
    <textarea class="form-control" id="description" name="description" rows="4"
              placeholder="Jelaskan portofolio atau pencapaianmu...">{{ old('description', $portfolio?->description) }}</textarea>
    @error('description') <small class="error">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label for="file">Unggah Berkas (PDF/JPG/PNG/WEBP, maksimal 5 MB)</label>
    <input class="form-control" type="file" id="file" name="file"
           accept=".pdf,.jpg,.jpeg,.png,.webp">
    @error('file') <small class="error">{{ $message }}</small> @enderror

    @if(isset($portfolio) && $portfolio->file_path)
        <small class="muted">Berkas saat ini: {{ basename($portfolio->file_path) }}</small>
    @endif
</div>

<div class="form-group">
    <label for="external_url">Tautan Eksternal</label>
    <input class="form-control" type="url" id="external_url" name="external_url"
           value="{{ old('external_url', $portfolio?->external_url) }}"
           placeholder="https://github.com/username/project">
    @error('external_url') <small class="error">{{ $message }}</small> @enderror
</div>

<div class="form-group">
    <label for="issued_at">Tanggal Proyek / Sertifikat</label>
    <input class="form-control" type="date" id="issued_at" name="issued_at"
           value="{{ old('issued_at', $portfolio?->issued_at?->format('Y-m-d')) }}">
    @error('issued_at') <small class="error">{{ $message }}</small> @enderror
</div>

<div class="form-actions">
    <button type="submit" class="submit-btn">{{ $buttonText }}</button>
    <a href="{{ route('mahasiswa.portfolios.index') }}" class="back-btn">Batal</a>
</div>