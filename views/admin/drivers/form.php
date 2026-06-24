<?php $item = $item ?? null; ?>
<h1><?= $item ? 'Редактировать' : 'Новый' ?> курьер</h1>
<form method="post" action="<?= $item ? '/admin/drivers/'.$item['id'] : '/admin/drivers' ?>">
    <label>Имя</label>
    <input name="name" value="<?= $item['name'] ?? '' ?>">
    <label>Телефон</label>
    <input name="phone" value="<?= $item['phone'] ?? '' ?>">
    <label>Статус</label>
    <select name="status">
        <option value="available" <?=($item['status'] ?? '')==='available' ? 'selected': ''?>>available</option>
        <option value="busy" <?=($item['status'] ?? '')==='busy' ? 'selected': ''?>>busy</option>
        <option value="offline" <?=($item['status'] ?? '')==='offline' ? 'selected': ''?>>offline</option>
    </select>
    <button>Сохранить</button>
</form>
