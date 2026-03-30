<tbody>
    <?php if (empty($stats)): ?>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td><?=trans("no_request_found_standart")?></td>      
            <td></td>          
        </tr>
    <?php else: ?>
    <?php foreach ($stats as $stat): ?>
        <tr>
            <td></td>
            <td><input type="checkbox" class="checkboxes checkbox-input" name="checkbox[]" /></td>
            </td><td>
            <td><?= $stat->study_code; ?></td>
            <td><?= $stat->nb_demande_14j; ?></td>
            <td></td>
            <td><?= $stat->nb_demande_plus_14j; ?></td>
        </tr>
    <?php endforeach; ?>
    <?php endif; ?>
</tbody>