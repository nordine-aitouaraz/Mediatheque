<?php if (isset($data['late_borrows']) and !empty($data['late_borrows'])): ?>
    <section>
        <div class='container'>
            <div class="alert alert-error">
                <h4 class="alert-retard">
                    <i class="fas fa-exclamation-triangle"></i> Emprunts en retard
                </h4>
                <p>
                    Vous avez <?= count($data['late_borrows']) ?> emprunt(s) en retard.
                    Vous ne pouvez pas effectuer de nouveaux emprunts tant que ces médias ne sont pas retournés.
                </p>
            </div>
        </div>
    </section>
<?php endif; ?>

<section class="profile-section">
    <div class="profile-container">
        <div class="profile-grid">
            <div class="profile-left">
                <div class="profile-card">
                    <h1 class="profile-title">Mon profil</h1>
                    <div id="profile-view" class="profile-view">
                        <div class="profile-info">
                            <form method="post" class="profile-form">
                                <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                                <div class="profile-info">
                                    <div><strong>Prénom :</strong></div>
                                    <input type="text" name="first_name" placeholder="Prénom" required value="<?php echo esc($first_name ?? ''); ?>" minlength=2 maxlength=50 class="form-input">
                                    <div><strong>Nom :</strong></div>
                                    <input type="text" name="last_name" placeholder="Nom" required value="<?php echo esc($last_name ?? ''); ?>" minlength="2" maxlength="50" class="form-input">
                                    <div><strong>Email :</strong></div>
                                    <input type="email" name="email" placeholder="Email" required value="<?php echo esc($email ?? ''); ?>" maxlength="100" class="form-input">
                                    <p>Laissez vide si pas de changement: </p>
                                    <div><strong>Mot de passe</strong></div>
                                    <input type="password" id="password" name="password" minlength="8"
                                        placeholder="" value="" class="form-input" autocomplete="off">
                                    <div><strong>Confirmer le mot de passe</strong></div>
                                    <input type="password" id="confirm_password" name="confirm_password" minlength="8"
                                        placeholder="" value="" class="form-input">
                                </div>
                                <div class="form-actions">
                                    <button class="btn btn-primary" type="submit">Enregistrer Modifications</button>
                                    <a class="btn btn-logout" href="<?php echo url('auth/logout'); ?>">Déconnexion</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="profile-card">
                    <h1 class="profile-title">Mes statistiques</h1>
                    <div class="profile-stats mt-3">
                        <div class="stats-grid">
                            <div class="stat-item">
                                <i class="fas fa-sign-in-alt"></i>
                                <div>
                                    <strong><?= $user_stats['monthly_connections'] ?? 0 ?></strong>
                                    <small>Connexions ce mois</small>
                                </div>
                            </div>
                            <div class="stat-item">
                                <i class="fas fa-clock"></i>
                                <div>
                                    <strong>
                                        <?php
                                        $total_time = $user_stats['total_time_spent'] ?? 0;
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
                                    </strong>
                                    <small>Temps total passé</small>
                                </div>
                            </div>
                            <div class="stat-item">
                                <i class="fas fa-calendar-alt"></i>
                                <div>
                                    <strong>
                                        <?php if (!empty($user_stats['last_login'])): ?>
                                            <?php
                                            date_default_timezone_set('CET');
                                            $last_login = strtotime($user_stats['last_login']);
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
                                        <?php else: ?>
                                            Jamais
                                        <?php endif; ?>
                                    </strong>
                                    <small>Dernière connexion</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="profile-card">
                <h3 class="profile-subheading">Emprunts en cours</h3>
                <table class="table-class active-borrows-table">
                    <thead>
                        <th>Miniature</th>
                        <th>Titre</th>
                        <th class='mobile-hidden'>Date d'emprunt</th>
                        <th>Date limite de retour</th>
                        <th>Action</th>
                    </thead>
                    <tbody>
                        <?php if (!empty($data['active_borrows'])): ?>
                            <?php foreach ($data['active_borrows'] as $item): ?>
                                <tr>
                                    <td>
                                        <div class="ab-thumb">
                                            <img src="<?php e($item['image_url']); ?>" alt="Cover">
                                        </div>
                                    </td>
                                    <td><?php e($item['title']); ?></td>
                                    <td class='mobile-hidden'><?php e($item['borrow_date']); ?></td>
                                    <td>
                                        <?php
                                        if (isset($item['is_late']) && $item['is_late']) {
                                            echo '<span class="table-item-alert">' . esc($item['return_date']) . ' (En retard)</span>';
                                        } else {
                                            echo esc($item['return_date']);
                                        }
                                        ?>
                                    </td>
                                    <td>
                                        <form method='post' action="<?php e(BASE_URL . 'borrow/return') ?>">
                                            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>">
                                            <input type="hidden" value="home/profile" name="redirect_page">
                                            <input type="hidden" value="<?php e($item['media_id']) ?>" name="media_id">
                                            <input type="hidden" value="<?php e($item['id']) ?>" name="borrow_id">
                                            <input type="submit" value="Rendre" name="submit" class="btn btn-secondary btn-sm">
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td>
                                    <div class="ab-thumb"></div>
                                </td>
                                <td></td>
                                <td></td>
                                <td></td>
                                <td></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>

                <section class="profile-history-section">
                    <h3 class="profile-subheading">Derniers emprunts rendus</h3>
                    <table class="table-class active-borrows-table">
                        <thead>
                            <th>Miniature</th>
                            <th>Titre</th>
                            <th class='mobile-hidden'>Emprunté le</th>
                            <th>Rendu le</th>
                        </thead>
                        <tbody>
                            <?php if (!empty($data['recent_returns'])): ?>
                                <?php foreach ($data['recent_returns'] as $item): ?>
                                    <tr>
                                        <td>
                                            <div class="ab-thumb">
                                                <img src="<?php e($item['image_url']); ?>" alt="Cover">
                                            </div>
                                        </td>
                                        <td><?php e($item['title']); ?></td>
                                        <td class='mobile-hidden'><?php e($item['borrow_date']); ?></td>
                                        <td><?php e($item['returned_date']); ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td>
                                        <div class="ab-thumb"></div>
                                    </td>
                                    <td></td>
                                    <td></td>
                                    <td></td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </section>
            </div>
        </div>
    </div>
</section>