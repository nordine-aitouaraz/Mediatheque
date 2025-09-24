<div class="chart-section">
    <h5>État des Emprunts</h5>
    <div class="pie-chart" id="borrowChart">
        <?php
        $active_borrows = $borrow_count ?? 0;
        $late_borrows_count = count($late_borrows ?? []);
        $returned_estimated = max(0, $total_borrows - $active_borrows - 50); // Estimation
        $total_borrow_operations = $active_borrows + $late_borrows_count + $returned_estimated;

        if ($total_borrow_operations > 0) {
            $borrow_data = [
                ['label' => 'En cours', 'count' => $active_borrows, 'color' => '#10b981'],
                ['label' => 'En retard', 'count' => $late_borrows_count, 'color' => '#ef4444'],
                ['label' => 'Rendus', 'count' => $returned_estimated, 'color' => '#6b7280']
            ];

            $current_angle = 0;
            foreach ($borrow_data as $data) {
                if ($data['count'] > 0) {
                    $percentage = ($data['count'] / $total_borrow_operations) * 100;
                    $angle = ($data['count'] / $total_borrow_operations) * 360;

                    echo "<div class='pie-slice' data-type='" . $data['label'] . "' ";
                    echo "data-count='" . $data['count'] . "' data-percentage='" . round($percentage, 1) . "' ";
                    echo "style='--start-angle: " . $current_angle . "deg; --end-angle: " . ($current_angle + $angle) . "deg; ";
                    echo "--slice-color: " . $data['color'] . ";'></div>";

                    $current_angle += $angle;
                }
            }
        }
        ?>
        <div class="pie-center">
            <div class="pie-total"><?= $active_borrows + $late_borrows_count ?></div>
            <div class="pie-label">Actifs</div>
        </div>
    </div>
    <div class="chart-legend">
        <?php
        if ($total_borrow_operations > 0) {
            foreach ($borrow_data as $data) {
                if ($data['count'] > 0) {
                    $percentage = ($data['count'] / $total_borrow_operations) * 100;
                    echo "<div class='legend-item'>";
                    echo "<span class='legend-color' style='background-color: " . $data['color'] . ";'></span>";
                    echo "<span class='legend-text'>" . $data['label'] . " (" . $data['count'] . " - " . round($percentage, 1) . "%)</span>";
                    echo "</div>";
                }
            }
        }
        ?>
    </div>
</div>