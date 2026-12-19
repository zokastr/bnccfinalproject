@php($isEdit = isset($item) && $item->exists)

<div class="form-grid">
    <div class="form-group {{ $errors->has('category_id') ? 'has-error' : '' }}">
        <label for="category_id">Kategori Barang</label>
        <select id="category_id" name="category_id" required>
            <option value="">-- Pilih kategori --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $isEdit ? $item->category_id : '') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <small class="field-error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group {{ $errors->has('name') ? 'has-error' : '' }}">
        <label for="name">Nama Barang</label>
        <input type="text" id="name" name="name" value="{{ old('name', $isEdit ? $item->name : '') }}" minlength="5" maxlength="80" required>
        <div class="hint">Minimal 5 huruf, maksimal 80 huruf.</div>
        @error('name') <small class="field-error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group {{ $errors->has('price') ? 'has-error' : '' }}">
        <label for="price">Harga Barang</label>
        <div class="input-group">
            <span class="prefix">Rp.</span>
            <input type="number" id="price" name="price" value="{{ old('price', $isEdit ? $item->price : '') }}" min="0" step="1" required>
        </div>
        <div class="hint">Isi angka saja, contoh: 25000 (tampil sebagai Rp. 25.000).</div>
        @error('price') <small class="field-error">{{ $message }}</small> @enderror
    </div>

    <div class="form-group {{ $errors->has('stock') ? 'has-error' : '' }}">
        <label for="stock">Jumlah Barang</label>
        <input type="number" id="stock" name="stock" value="{{ old('stock', $isEdit ? $item->stock : '') }}" min="0" step="1" required>
        <div class="hint">Harus menggunakan angka. Isi 0 jika stok habis.</div>
        @error('stock') <small class="field-error">{{ $message }}</small> @enderror
    </div>
</div>

<div class="form-group {{ $errors->has('photo') ? 'has-error' : '' }}">
    <label for="photo">Foto Barang</label>

    @if ($isEdit && $item->photo)
        <div style="margin-bottom:10px">
            <img src="{{ $item->photo_url }}" alt="{{ $item->name }}" class="thumb" style="width:120px;height:120px">
            <label class="checkbox" style="margin-top:8px">
                <input type="checkbox" name="remove_photo" value="1"> Hapus foto saat ini
            </label>
        </div>
    @endif

    <input type="file" id="photo" name="photo" accept="image/png,image/jpeg,image/webp">
    <div class="hint">Format jpg, jpeg, png, atau webp. Maksimal 2 MB.@if ($isEdit && $item->photo) Pilih file baru untuk mengganti foto.@endif</div>
    @error('photo') <small class="field-error">{{ $message }}</small> @enderror
</div>

<div class="actions">
    <button type="submit" class="btn">{{ $isEdit ? 'Simpan Perubahan' : 'Tambah Barang' }}</button>
    <a href="{{ route('admin.items.index') }}" class="btn btn-light">Batal</a>
</div>
