<div id="section-emprunts">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Historique des emprunts</h2>
        <!-- Barre de recherche emprunts -->
        <div class="search-container">
            <form method="GET" action="<?= url('admin/main#section-emprunts') ?>" class="d-flex">
                <input type="text"
                    name="borrow_search"
                    class="form-control form-control-sm me-2"
                    placeholder="Rechercher par nom ou titre..."
                    value="<?= escape($borrow_search ?? '') ?>">
                <button type="submit" class="btn btn-outline-primary btn-sm me-1">
                    <i class="fas fa-search"></i>
                </button>
                <?php if (!empty($borrow_search)): ?>
                    <a href="<?= url('admin/main#section-emprunts') ?>" class="btn btn-outline-secondary btn-sm">
                        <i class="fas fa-times"></i>
                    </a>
                <?php endif; ?>
                <!-- Préserver la recherche d'utilisateurs si elle existe -->
                <?php if (!empty($user_search)): ?>
                    <input type="hidden" name="user_search" value="<?= escape($user_search) ?>">
                <?php endif; ?>
            </form>
        </div>
    </div>
    <?php if (!empty($borrow_search)): ?>
        <div class="mb-2">
            <small class="text-muted">
                <i class="fas fa-info-circle"></i>
                Résultats pour "<?= escape($borrow_search) ?>"
            </small>
        </div>
    <?php endif; ?>
    <div class='content' id='borrows'>
        <div class='container'>
            <div class="table-responsive">
                <table class="table-class">
                    <thead>
                        <th>Borrow ID</th>
                        <th>User</th>
                        <th>Media</th>
                        <th class='mobile-hidden'>Title</th>
                        <th class='mobile-hidden'>Type</th>
                        <th class='mobile-hidden'>Borrow Date</th>
                        <th class='mobile-hidden'>Return Delay</th>
                        <th>Status</th>
                        <th>Force Return</th>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($borrow_list as $item) { ?>
                            <tr class="table-item">
                                <td><?php e($item['id']); ?></td>
                                <td><?php e($item['user_id']); ?></td>
                                <td><?php e($item['media_id']); ?></td>
                                <td class='mobile-hidden'><?php e($item['title']); ?></td>
                                <td class='mobile-hidden'><?php e($item['type']); ?></td>
                                <td class='mobile-hidden'><?php e($item['borrow_date']); ?></td>
                                <td class='mobile-hidden'><?php if ($item['return_delay'] >= 0)
                                                                e($item['return_delay']);
                                                            else
                                                                e($item['return_date']); ?></td>
                                <td><?php e($item['status']); ?></td>
                                <td>
                                    <form method='post' action="<?php e(BASE_URL . "borrow/return") ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                                        <input type="hidden" value="admin/main" name="redirect_page">
                                        <input type="hidden" value="<?php e($item['media_id']) ?>" name="media_id">
                                        <input type="hidden" value="<?php e($item['id']) ?>" name="borrow_id">
                                        <input type="submit" <?php if ($item['status'] === 'borrowed') echo "value='Rendre Media'";
                                                                else echo "value='Rendre Media' disabled"; ?> name="submit">
                                    </form>
                                    <form method='post' action="<?php e(BASE_URL . "borrow/return") ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                                        <input type="hidden" value="admin/main" name="redirect_page">
                                        <input type="hidden" value="true" name="undo">
                                        <input type="hidden" value="<?php e($item['media_id']) ?>" name="media_id">
                                        <input type="hidden" value="<?php e($item['id']) ?>" name="borrow_id">
                                        <input type="submit" <?php if ($item['status'] !== 'borrowed') echo 'value=Remettre Media';
                                                                else echo 'value="Remettre Media" disabled'; ?> name="submit">
                                    </form>
                                </td>
                            </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div>
                <?php
                //print_r($data);
                if ($total_borrows > $borrows_per_page) {
                    for ($i = $min_borrow_page; $i <= $max_borrow_page; $i += 1) {
                        if ($i == get('borrow_page') or ($i == 1 and get('borrow_page') == null))
                            $page_btn_class = 'btn-primary btn';
                        else
                            $page_btn_class = 'btn';
                        echo "<a href='" . BASE_URL . "admin/main?borrow_page=" . $i . "#borrows' class='" . $page_btn_class . "'>Page " . $i . "</a>";
                    }
                }
                ?>
            </div>
        </div>
    </div>
</div>