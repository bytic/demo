<tr>
    <td><?= $this->e($item->getName()) ?></td>
    <td><?= $this->e($item->email) ?></td>
    <td><?= $item->isAdmin() ? 'Administrator' : 'User' ?></td>
    <td><?= $item->last_login ? date('j M Y, H:i', strtotime($item->last_login)) : 'Never' ?></td>
</tr>
