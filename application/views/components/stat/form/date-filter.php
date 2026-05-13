<form action="" method="get" class="date-filter">
    <div class="form-group">
        <select class="form-control" name="mois" id="month">
            <?php foreach($months as $key => $month_value): ?>
                <option value="<?= $key ?>" <?= $key == $month ? 'selected' : '' ?>><?= $month_value ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="form-group">
        <select class="form-control" name="annee" id="year">
            <?php foreach($verification_dates as $verification_date): ?>
                <option value="<?= $verification_date->verif_date_year ?>" <?= $verification_date->verif_date_year == $year ? 'selected' : '' ?>><?= $verification_date->verif_date_year ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <button class="btn btn-secondary" type="submit">OK</button>
</form>