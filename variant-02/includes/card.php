<article class="card">
<span class="tag"><?= e($item['sport']) ?></span>
<h2><a href="detail.php?id=<?= (int) $item['id'] ?>"><?= e($item['title']) ?></a></h2>
<p class="meta"><?= e(substr($item['created_at'], 0, 10)) ?></p>
<p class="summary"><?= e(mb_strimwidth($item['content'], 0, 140, '…')) ?></p>
<a href="detail.php?id=<?= (int) $item['id'] ?>">Читать новость</a>
</article>
