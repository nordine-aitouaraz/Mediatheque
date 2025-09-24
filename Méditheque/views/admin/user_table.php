<div class="row">
    <div class="col-12">
        <div class="card" id="section-users">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4><i class="fas fa-users"></i> Gestion des Utilisateurs</h4>
                <span class="badge bg-info"><?= $total_users ?> utilisateur(s)</span>
            </div>
            <div class="card-body">
                <!-- Barre de recherche utilisateurs -->
                <div class="row mb-3">
                    <div class="col-md-6">
                        <form method="GET" action="<?= url('admin/main#section-users') ?>" class="d-flex">
                            <input type="text"
                                name="user_search"
                                class="form-control form-control-sm me-2"
                                placeholder="Rechercher par nom ou email..."
                                value="<?= escape($user_search ?? '') ?>">
                            <button type="submit" class="btn btn-outline-primary btn-sm me-1">
                                <i class="fas fa-search"></i>
                            </button>
                            <?php if (!empty($user_search)): ?>
                                <a href="<?= url('admin/main#section-users') ?>" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-times"></i>
                                </a>
                            <?php endif; ?>
                            <!-- Préserver la recherche d'emprunts si elle existe -->
                            <?php if (!empty($borrow_search)): ?>
                                <input type="hidden" name="borrow_search" value="<?= escape($borrow_search) ?>">
                            <?php endif; ?>
                        </form>
                    </div>
                    <?php if (!empty($user_search)): ?>
                        <div class="col-md-6">
                            <small class="text-muted">
                                <i class="fas fa-info-circle"></i>
                                Résultats pour "<?= escape($user_search) ?>"
                            </small>
                        </div>
                    <?php endif; ?>
                </div>
                <?php if (empty($users)): ?>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i> Aucun utilisateur trouvé.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th class='mobile-hidden'>ID</th>
                                    <th>Nom</th>
                                    <th class='mobile-hidden'>Emprunts</th>
                                    <th class='mobile-hidden'>Email</th>
                                    <th class='mobile-hidden'>Connexions</th>
                                    <th class='mobile-hidden'>Temps passé</th>
                                    <th class='mobile-hidden'>Dernière connexion</th>
                                    <th>Rôle</th>
                                    <th class='mobile-hidden'>Inscription</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                foreach ($users as $user): ?>
                                    <tr>
                                        <td class='mobile-hidden'><?= $user['id'] ?></td>
                                        <td>
                                            <strong><?= escape($user['first_name'] . ' ' . $user['last_name']) ?></strong>
                                        </td>
                                        <td class='mobile-hidden'>
                                            <span class="badge bg-warning text-dark" title="En cours">
                                                <i class="fas fa-book"></i> <?= $user['borrow_stats']['active'] ?? 0 ?>
                                            </span>
                                            <?php if (($user['borrow_stats']['late'] ?? 0) > 0): ?>
                                                <span class="badge bg-danger position-relative" title="En retard">
                                                    <i class="fas fa-exclamation-triangle"></i> <?= $user['borrow_stats']['late'] ?>
                                                    <span class="late-detail-popover late-detail">
                                                        <strong>Emprunts en retard :</strong>
                                                        <ul class="mb-0">
                                                            <?php foreach ($user['late_borrows_detail'] as $late): ?>
                                                                <li>
                                                                    <span class="text-primary">#<?= $late['id'] ?></span> -
                                                                    <?= escape($late['title']) ?>
                                                                    <small>(<?= esc(format_date_fr_abbr($late['borrow_date'])) ?>, retard : <?= $late['return_delay'] ?>j)</small>
                                                                    <a href="<?= url('admin/force_return/' . $late['id']) ?>" class="btn btn-xs btn-outline-success ms-2 return-button" onclick="return confirm('Forcer le retour de cet emprunt ?')">
                                                                        Forcer retour
                                                                    </a>
                                                                </li>
                                                            <?php endforeach; ?>
                                                        </ul>
                                                    </span>
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class='mobile-hidden'><?= escape($user['email']) ?></td>
                                        <td class='mobile-hidden'>
                                            <div class="text-center">
                                                <span class="badge bg-info" title="Connexions ce mois">
                                                    <i class="fas fa-sign-in-alt"></i> <?= $user['monthly_connections'] ?? 0 ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td class='mobile-hidden'>
                                            <div class="text-center">
                                                <span class="badge bg-success" title="Temps total passé">
                                                    <i class="fas fa-clock"></i>
                                                    <?php
                                                    $total_time = $user['total_time_spent'] ?? 0;
                                                    if ($total_time < 60) {
                                                        echo $total_time . 's';
                                                    } elseif ($total_time < 3600) {
                                                        echo floor($total_time / 60) . 'min';
                                                    } else {
                                                        $hours = floor($total_time / 3600);
                                                        $minutes = floor(($total_time % 3600) / 60);
                                                        echo $hours . 'h' . ($minutes > 0 ? ' ' . $minutes . 'min' : '');
                                                    }
                                                    ?>
                                                </span>
                                            </div>
                                        </td>
                                        <td class='mobile-hidden'>
                                            <div class="text-center">
                                                <?php if (!empty($user['last_login'])): ?>
                                                    <small class="text-muted" title="<?= date('d/m/Y H:i:s', strtotime($user['last_login'])) ?>">
                                                        <i class="fas fa-calendar-alt"></i>
                                                        <?php
                                                        date_default_timezone_set('CET');
                                                        $last_login = strtotime($user['last_login']);
                                                        $now = strtotime(date('Y-m-d H:i:s'));
                                                        $diff = $now - $last_login;

                                                        if ($diff < 3600) {
                                                            echo 'Il y a ' . floor($diff / 60) . ' min';
                                                        } elseif ($diff < 86400) {
                                                            echo 'Il y a ' . floor($diff / 3600) . ' h';
                                                        } elseif ($diff < 2592000) {
                                                            echo 'Il y a ' . floor($diff / 86400) . ' j';
                                                        } else {
                                                            echo esc(format_date_fr_abbr($last_login));
                                                        }
                                                        ?>
                                                    </small>
                                                <?php else: ?>
                                                    <small class="text-muted">Jamais connecté</small>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td>
                                            <?php if ($user['admin'] === 1): ?>
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-crown"></i> Administrateur
                                                </span>
                                            <?php else: ?>
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-user"></i> Utilisateur
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                        <td class='mobile-hidden'>
                                            <small class="text-muted">
                                                <?= esc(format_date_fr_abbr($user['created_at'])) ?>
                                            </small>
                                        </td>
                                        <td>
                                            <!-- Actions admin -->
                                            <?php if ($user['id'] != current_user_id()): ?>
                                                <?php if ($user['admin'] === 0): ?>
                                                    <a href="<?= url('admin/promote_user/' . $user['id']) ?>" class="btn btn-sm btn-success" title="Promouvoir" onclick="return confirm('Promouvoir cet utilisateur en administrateur ?')">
                                                        <i class="fas fa-arrow-up"></i>
                                                    </a>
                                                <?php else: ?>
                                                    <a href="<?= url('admin/demote_user/' . $user['id']) ?>" class="btn btn-sm btn-warning" title="Rétrograder" onclick="return confirm('Rétrograder cet administrateur en utilisateur ?')">
                                                        <i class="fas fa-arrow-down"></i>
                                                    </a>
                                                <?php endif; ?>
                                                <a href="<?= url('admin/edit_user/' . $user['id']) ?>" class="btn btn-sm btn-primary" title="Modifier">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <a href="<?= url('admin/delete_user/' . $user['id']) ?>" class="btn btn-sm btn-danger" title="Supprimer" onclick="return confirm('Supprimer cet utilisateur ? Cette action est irréversible.')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                                <a href="<?= url('admin/reset_password/' . $user['id']) ?>" class="btn btn-sm btn-secondary" title="Réinitialiser le mot de passe">
                                                    <i class="fas fa-key"></i>
                                                </a>
                                            <?php else: ?>
                                                <span class="badge bg-primary">
                                                    <i class="fas fa-star"></i> Vous
                                                </span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <div>
                            <?php if ($total_users > $users_per_page) {
                                for ($i = $min_user_page; $i <= $max_user_page; $i += 1) {
                                    if ($i == get('user_page') or ($i == 1 and get('user_page') == null))
                                        $page_btn_class = 'btn-primary btn';
                                    else
                                        $page_btn_class = 'btn';
                                    echo "<a href='" . BASE_URL . "admin/main?user_page=" . $i . "#users' id='users' class='" . $page_btn_class . "'>Page " . $i . "</a>";
                                }
                            }
                            ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>