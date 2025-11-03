<div class="matches-placeholder">
    <?php for ($i = 0; $i < 3; $i++) : ?>
        <div class="matches-league">
            <div class="league-header skeleton-text"></div>
            <div class="matches-list">
                <?php for ($j = 0; $j < 2; $j++) : ?>
                    <div class="match-card skeleton-card">
                        <div class="match-info">
                            <div class="team">
                                <div class="logo skeleton-box"></div>
                                <div class="team-name skeleton-text short"></div>
                            </div>

                            <div class="match-center">
                                <div class="score skeleton-text short"></div>
                                <div class="time skeleton-text"></div>
                            </div>

                            <div class="team">
                                <div class="logo skeleton-box"></div>
                                <div class="team-name skeleton-text short"></div>
                            </div>
                        </div>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    <?php endfor; ?>
</div>