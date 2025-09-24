<div class="card-body">
    <div class="row text-center admin-stats-sub">
        <div class="col-md-4 mb-2">
            <div class="border rounded p-2">
                <strong>Médias par catégorie</strong><br>
                <?php if (!empty($medias_by_cat)): ?>
                    <?php foreach ($medias_by_cat as $cat): ?>
                        <span class="badge bg-secondary mb-1"> <?= escape($cat['type']) ?> : <?= $cat['count'] ?> </span><br>
                    <?php endforeach; ?>
                <?php else: ?>
                    <span class="text-muted">Aucune donnée</span>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-4 mb-2">
            <div class="border rounded p-2">
                <strong>Emprunts en cours (total)</strong><br>
                <span class="badge bg-warning text-dark fs-5"> <?= $borrow_count ?? 0 ?> </span>
                <?php if (!empty($active_borrows_list)): ?>
                    <ul class="list-unstyled mt-2 mb-0 admin-list">
                        <?php foreach ($active_borrows_list as $borrow): ?>
                            <li>
                                <span class="text-primary"><?= escape($borrow['title']) ?></span>
                                <small>(par <?= escape($borrow['first_name'] . ' ' . $borrow['last_name']) ?>, <?= date('d/m/Y', strtotime($borrow['borrow_date'])) ?>)</small>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <span class="text-muted">Aucun emprunt en cours</span>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-4 mb-2">
            <div class="border rounded p-2">
                <strong>Emprunts en retard</strong><br>
                <?php if (!empty($late_borrows)): ?>
                    <ul class="list-unstyled mt-2 mb-0 admin-list">
                        <?php foreach ($late_borrows as $late): ?>
                            <li>
                                <span class="text-danger">#<?= $late['id'] ?></span> -
                                <?= escape($late['media_title']) ?>
                                <small>(par <?= escape($late['user_name']) ?>, <?= date('d/m/Y', strtotime($late['borrow_date'])) ?>)</small>
                                <a href="<?= url('admin/force_return/' . $late['id']) ?>" class="btn btn-xs btn-outline-success ms-2 return-button" onclick="return confirm('Forcer le retour de cet emprunt ?')">
                                    Forcer retour
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <span class="text-muted">Aucun emprunt en retard</span>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>