<div class="chart-section">
    <h5>Répartition des Médias par Genre</h5>
    <div class="pie-chart" id="mediaChart">
        <?php
        $media_total = 0;
        $media_colors = ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#44f63bff', '#eeff00ff', '#f50bdeff', '#276704ff', '#a6b9ffff'];
        $color_index = 0;

        if (!empty($medias_by_genre)) {
            foreach ($medias_by_genre as $cat) {
                $media_total += $cat['count'];
            }

            $current_percentage = 0;
            foreach ($medias_by_genre as $cat) {
                $percentage = ($cat['count'] / $media_total) * 100;

                echo "<div class='pie-slice' ";
                echo "style='--start-angle: " . $current_percentage . "%; --end-angle: " . ($current_percentage + $percentage) . "%; ";
                echo "--slice-color: " . $media_colors[$color_index % count($media_colors)] . ";'></div>";

                $current_percentage += $percentage;
                $color_index++;
            }
        }
        ?>
        <div class="pie-center">
            <div class="pie-total"><?= $media_total ?></div>
            <div class="pie-label">Médias</div>
        </div>
    </div>
    <div class="chart-legend">
        <?php
        $color_index = 0;
        if (!empty($medias_by_genre)) {
            foreach ($medias_by_genre as $cat) {
                $percentage = ($cat['count'] / $media_total) * 100;
                echo "<div class='legend-item'>";
                echo "<span class='legend-color' style='background-color: " . $media_colors[$color_index % count($media_colors)] . ";'></span>";
                echo "<span class='legend-text'>" . escape($cat['genre']) . " (" . $cat['count'] . " - " . round($percentage, 1) . "%)</span>";
                echo "</div>";
                $color_index++;
            }
        }
        ?>
    </div>
</div>