<h2>Daftar Kategori</h2>
<?php $db = new Database(); $rows = $db->getAll("kategori", "nama ASC"); ?>
<p><a href="<?= e($base) ?>/kategori/tambah">+ Tambah Kategori</a></p>
<table class="data">
<tr><th>No</th><th>Nama</th><th>Aksi</th></tr>
<?php if (!$rows): ?><tr><td colspan="3">Belum ada kategori.</td></tr><?php endif; ?>
<?php foreach ($rows as $i => $r): ?>
<tr>
  <td><?= $i + 1 ?></td>
  <td><?= e($r["nama"]) ?></td>
  <td>
    <a href="<?= e($base) ?>/kategori/ubah?id=<?= (int)$r["id"] ?>">Ubah</a>
    <form class="inline" method="post" action="<?= e($base) ?>/kategori/hapus"
          onsubmit="return confirm('Hapus kategori ini?')">
      <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
      <input type="hidden" name="id" value="<?= (int)$r["id"] ?>">
      <button type="submit" class="btn-del">Hapus</button>
    </form>
  </td>
</tr>
<?php endforeach; ?>
</table>
