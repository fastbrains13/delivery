<?php /** @var array $items */ ?>
<h1>Курьеры</h1>
<a class="btn" href="/admin/drivers/create">+ Новый курьер</a>
<ul>
<?php foreach ($items as $d): ?>
    <li>
        <strong><?=htmlspecialchars($d['name'])?></strong> — <?=htmlspecialchars($d['phone'])?> — <?=htmlspecialchars($d['status'])?> 
        <a href="/admin/drivers/<?= $d['id'] ?>/edit">править</a>
        <form method="post" action="/admin/drivers/<?= $d['id'] ?>/delete" style="display:inline" onsubmit="return confirm('Удалить курьера?')">
            <button class="btn">×</button>
        </form>
    </li>
<?php endforeach; ?>
</ul>
