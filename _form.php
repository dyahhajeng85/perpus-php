<?php
header('Location: buku/');
exit;
?>
required>
</div>
<div class="col-md-6 mb-3">
<label class="form-label">Penerbit</label>
<input type="text" name="penerbit" class="form-control" maxlength="50" value="<?= e($buku['penerbit']) ?>">
</div>
<div class="col-md-6 mb-3">
<label class="form-label">Tahun Terbit</label>
<input type="number" name="tahun_terbit" class="form-control" min="1900" max="2100" value="<?= e($buku['tahun_terbit']) ?>">
</div>
<div class="col-md-6 mb-3">
<label class="form-label">Stok</label>
<input type="number" name="stok" class="form-control" min="0" value="<?= e($buku['stok']) ?>" required>
</div>
</div>
<button type="submit" class="btn btn-primary">Simpan</button>
<a href="index.php" class="btn btn-secondary">Batal</a>
</form>
