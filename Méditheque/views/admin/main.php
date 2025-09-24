<div class="container mt-4">
    <!-- Tableau de bord statistiques -->
    <div class="row mb-4">
        <div class="col-12 admin-stats">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-chart-bar"></i> Statistiques générales
                </div>
                <?php require 'general_stats.php'; ?>
            </div>

            <!-- Section Graphiques Statistiques -->
            <div class="card admin-charts-card">
                <div class="card-header">
                    <h4><i class="fas fa-chart-pie"></i> Analyse des Données</h4>
                </div>
                <div class="card-body">
                    <div class="charts-container">
                        <!-- Graphique Répartition des Médias -->
                        <?php require 'genres_piechart.php' ?>
                        <!-- Graphique Statut des Emprunts -->
                        <?php //require 'borrow_piechart.php'; 
                        ?>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-user-plus"></i> Ajouter un utilisateur
                </div>
                <!-- Ajout utilisateurs -->
                <?php require 'add_user.php' ?>
            </div>
        </div>
    </div>
    <!-- Tableau Emprunts -->
    <?php require 'borrow_history.php' ?>
    <!-- Tableau Users -->
    <?php require 'user_table.php'; ?>
    <div>
        <a class="btn" href="<?php echo BASE_URL . 'admin/clean_uploads' ?>">Supprimer les images non utilisées.</a>
    </div>
</div>