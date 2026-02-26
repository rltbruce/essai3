<tbody>
    <?php if (empty($stats)): ?>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>       
            <td><?=trans("no_request_found_standart")?></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>            
        </tr>
    <?php else: ?>
    <?php foreach ($stats as $stat): ?>
        <tr>
            <td></td>
            <td>
                <input type="checkbox" class="checkboxes checkbox-input" name="checkbox[]" />
            </td>
            <td><?= $stat['verification_date']; ?></td>
            <td><?= $stat['verificator_initiale']; ?></td>
            <td><?= $stat['payer_initiale']; ?></td>
            <td><?= $stat['study_code']; ?></td>
            <td>100%</td>
            <td><?= $stat['demands_count']; ?></td>
            <td><?= $stat['stat_count']; ?></td>
            <td><?= $stat['error_type']; ?></td>
            
        </tr>
    <?php endforeach; ?>
    <?php endif; ?>
</tbody>