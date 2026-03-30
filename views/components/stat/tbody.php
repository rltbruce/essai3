<tbody>
    <?php if (empty($stats)): ?>
        <tr>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>
            <td></td>    
            <!-- fiche 041  -->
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
            <td><?= $stat['study_code']; ?></td>
            <td><?= $stat['demands_count']; ?></td>
            <!-- fiche 041 -->
            <td>
                <?= $stat['new_count']; ?>
            </td>
            <td>
                <?= $stat['attenteverif_count']; ?>
            </td>
            
            <td><?= $stat['matched_verified_cells_nb']; ?></td>
            <td><?= $stat['error_nb']; ?></td>
            <td><?= $stat['error_type']; ?></td>
            <td><?= $stat['duplicated_count']; ?></td>
            <td class="input-error"><?= $stat['input_error_percent']; ?></td>
            <td><?= $stat['duplicate_percent']; ?></td>
        </tr>
    <?php endforeach; ?>
    <?php endif; ?>
</tbody>